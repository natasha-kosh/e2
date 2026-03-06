<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Events\InvoicePaidEvent;
use App\Http\Controllers\Controller;
use App\Models\BulkPayment;
use App\Models\House;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\WaterBillInvoice;
use App\Models\WaterPayment;
use App\Services\SmsNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentInvoiceMatchController extends Controller
{
    protected $smsService;

    public function __construct(SmsNotificationService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Show payment details and pending invoices (both rent and water)
     */
    public function show(BulkPayment $payment)
    {
        // Find the house by name first
        $house = House::where('name', $payment->house_no)->first();

        if (!$house) {
            return view('admin.payments_bulk_upload.partials.payment-details', [
                'payment' => $payment,
                'invoices' => collect([])
            ]);
        }

        // Get rent invoices
        $rentInvoices = Invoice::query()
            ->with(['tenant:id,name,phone', 'property:id,name', 'house:id,name'])
            ->whereHas('house', function ($query) use ($payment) {
                $query->where('name', $payment->house_no);
            })
            ->whereIn('status', [
                PaymentStatusEnum::PENDING->value,
                PaymentStatusEnum::OVERDUE->value,
                PaymentStatusEnum::PARTIALLY_PAID->value
            ])
            ->orderBy('invoice_date', 'asc')
            ->get()
            ->map(function ($invoice) {
                $invoice->invoice_type = 'rent';
                $invoice->balance_due = $invoice->amount - $invoice->amount_paid;
                return $invoice;
            });

        // Get water invoices
        $waterInvoices = WaterBillInvoice::query()
            ->with(['tenant:id,name,phone', 'property:id,name', 'house:id,name', 'waterReading:id,consumption,service_fee'])
            ->whereHas('house', function ($query) use ($payment) {
                $query->where('name', $payment->house_no);
            })
            ->whereIn('status', [
                PaymentStatusEnum::PENDING->value,
                PaymentStatusEnum::OVERDUE->value,
                PaymentStatusEnum::PARTIALLY_PAID->value
            ])
            ->orderBy('invoice_date', 'asc')
            ->get()
            ->map(function ($invoice) {
                $invoice->invoice_type = 'water';
                $invoice->balance_due = $invoice->amount - $invoice->paid_amount;
                $invoice->amount_paid = $invoice->paid_amount; // Normalize field name
                return $invoice;
            });

        // Merge both collections and sort by date
        $invoices = $rentInvoices->merge($waterInvoices)->sortBy('invoice_date');

        return view('admin.payments_bulk_upload.partials.payment-details', compact('payment', 'invoices'));
    }


    /**
     * Match and apply payment to selected invoices (both rent and water)
     */
    public function matchInvoices(Request $request, BulkPayment $bulkPayment)
    {
        $request->validate([
            'invoice_ids' => 'required|array',
            'invoice_ids.*' => 'required|string',
            'invoice_types' => 'required|array',
            'invoice_types.*' => 'required|in:rent,water',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $remainingAmount = $bulkPayment->remainingAmount();
            $totalAmountToApply = array_sum($request->amounts);

            // Validate total amount doesn't exceed remaining
            if ($totalAmountToApply > $remainingAmount) {
                return back()->with('error', 'Total amount to apply exceeds remaining payment amount.');
            }

            $appliedPayments = [];

            foreach ($request->invoice_ids as $index => $invoiceId) {
                $invoiceType = $request->invoice_types[$index];
                $amountToApply = (float) $request->amounts[$index];

                if ($amountToApply <= 0) {
                    continue;
                }

                if ($invoiceType === 'rent') {
                    $result = $this->applyRentPayment($invoiceId, $amountToApply, $bulkPayment);
                } else {
                    $result = $this->applyWaterPayment($invoiceId, $amountToApply, $bulkPayment);
                }

                $appliedPayments[] = $result;
            }

            // Update bulk payment status
            $bulkPayment->updateStatus();

            // Update the upload status based on all its payments
            $bulkPayment->upload->updateStatus();


            DB::commit();

            $message = count($appliedPayments) . ' payment(s) applied successfully!';

            return redirect()
                ->route('admin.payments-bulk-upload.show', $bulkPayment->upload_id)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment matching failed: ' . $e->getMessage(), [
                'bulk_payment_id' => $bulkPayment->id,
                'invoice_ids' => $request->invoice_ids,
            ]);

            return back()->with('error', 'Failed to apply payments: ' . $e->getMessage());
        }
    }

    /**
     * Unmatch a single payment from any bulk-payment / invoice associations and delete the Payment.
     *
     * POST /admin/payments/{payment}/unmatch
     */
    public function unmatch(BulkPayment $payment): JsonResponse
    {
        try {
            DB::transaction(function () use ($payment){
                $matches = DB::table('bulk_payment_invoice')
                ->where('bulk_payment_id', $payment->id)
                ->get();
                Log::info('Rent Matches found',[
                    'count' => $matches->count(),
                    'ids' => $matches->pluck('id')
                ]);
                $matchesWater = DB::table('bulk_payment_water_invoices')
                ->where('bulk_payment_id', $payment->id)
                ->get();
                Log::info('Water Matches found',[
                    'count' => $matchesWater->count(),
                    'ids' => $matchesWater->pluck('id')
                ]);
                foreach ($matches as $match) {
                    $invoice = Invoice::find($match->invoice_id);
                    // Revert the payment on the invoice
                    if ($invoice) {
                        $invoice->update([
                            'paid_amount' => max(0, $invoice->paid_amount - $match->amount_applied),
                        ]);
                        $invoice->updateStatus();
                    }
                    // Delete the match record
                    $paymentRecord = Payment::find($match->payment_id);
                    if ($paymentRecord){
                        $paymentRecord->delete();
                    }
                    DB::table('bulk_payment_invoice')->where('id', $match->id)->delete();
                    $payment->applied_amount -= $match->amount_applied;
                    $this->sendPaymentCancellationNotification($invoice, $match->amount_applied, 'rent');
                }
                $payment->updateStatus();

                foreach ($matchesWater as $match) {
                    $invoice = WaterBillInvoice::find($match->water_bill_invoice_id);
                    Log::info('Water Invoice found',[
                        'invoice_id' => $invoice ? $invoice->id : 'not found'
                    ]);
                    // Revert the payment on the water invoice
                    if ($invoice) {
                        $invoice->update([
                            'paid_amount' => max(0, $invoice->paid_amount - $match->amount_applied),
                        ]);
                        Log::info('Water Invoice paid amount updated',[
                            'invoice_id' => $invoice->id,
                            'new_paid_amount' => $invoice->paid_amount
                        ]);
                        if($invoice->paid_amount == 0){
                            $invoice->status = PaymentStatusEnum::PENDING->value;
                        } elseif ($invoice->paid_amount < $invoice->amount){
                            $invoice->status = PaymentStatusEnum::PARTIALLY_PAID->value;
                        } else {
                            $invoice->status = PaymentStatusEnum::PAID->value;
                        }
                        $invoice->save();
                        Log::info('Water Invoice status updated',[
                            'invoice_id' => $invoice->id,
                            'new_status' => $invoice->status
                        ]);
                        $this->sendPaymentCancellationNotification($invoice, $match->amount_applied, 'water');
                    }
                    // Delete the match record
                    $paymentRecord = WaterPayment::find($match->payment_id);
                    Log::info('Water Payment record deleted',[
                        'payment_id' => $match->payment_id
                    ]);
                    if ($paymentRecord){
                        $paymentRecord->delete();
                    }
                    Log::info('Water Payment record deleted',[
                        'payment_id' => $match->payment_id
                    ]);
                    DB::table('bulk_payment_water_invoices')->where('id', $match->id)->delete();
                    $payment->applied_amount -= $match->amount_applied;  
                }
                $payment->updateStatus();
            });

            $message = 'Payment(s) unmatched successfully!';

            return response()->json(['success' => true, 'message' => $message], 200);

        } catch (\Throwable $e) {
            Log::error('Failed to unmatch payment: ' . $e->getMessage(), [
                'bulk_payment_id' => $payment->id,
                'exception' => $e
            ]);

            return response()->json(['error' => 'Failed to unmatch payment: ' . $e->getMessage()], 500);
        }
    }
    public function destroy(BulkPayment $payment): JsonResponse
    {
        try {
            DB::beginTransaction();

            $paymentRecord = BulkPayment::find($payment->id);
            if ($paymentRecord) {
                $paymentRecord->delete();
            }

            DB::commit();

            $message = 'Payment deleted successfully.';

            return response()->json(['success' => true, 'message' => $message], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Failed to delete payment: ' . $e->getMessage(), [
                'bulk_payment_id' => $payment->id,
                'exception' => $e
            ]);

            return response()->json(['error' => 'Failed to delete payment: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Apply payment to a rent invoice
     */
    protected function applyRentPayment($invoiceId, float $amountToApply, BulkPayment $bulkPayment): array
    {
        $invoice = Invoice::with('tenant')->findOrFail($invoiceId);

        // Create the payment record
        $payment = Payment::create([
            'amount' => $amountToApply,
            'paid_at' => $bulkPayment->payment_date,
            'payment_method' => $bulkPayment->payment_method,
            'reference_number' => $bulkPayment->transaction_reference,
            'tenant_id' => $invoice->tenant_id,
            'payment_receipt' => null,
            'invoice_id' => $invoice->id,
            'recorded_by' => auth()->id(),
            'landlord_id' => $invoice->landlord_id,
            'commission' => $invoice->commission,
            'property_id' => $invoice->property_id,
            'house_id' => $invoice->house_id,
            'status' => PaymentStatusEnum::PAID,
        ]);

        // Apply the payment to the invoice
        $invoice->pay($amountToApply);

        // Link bulk payment to invoice
        $bulkPayment->invoices()->attach($invoice->id, [
            'payment_id' => $payment->id,
            'amount_applied' => $amountToApply,
            'applied_by' => auth()->id(),
        ]);

        // Update bulk payment applied amount
        $bulkPayment->applied_amount += $amountToApply;
        $bulkPayment->save();

        // Dispatch event if invoice is fully paid
        if ($invoice->status == PaymentStatusEnum::PAID) {
            InvoicePaidEvent::dispatch($invoice);
        }

        // Send SMS notification
        $this->sendPaymentNotification($invoice, $amountToApply, 'rent');

        return [
            'invoice' => $invoice,
            'payment' => $payment,
            'amount' => $amountToApply,
            'type' => 'rent'
        ];
    }

    /**
     * Apply payment to a water invoice
     */
    protected function applyWaterPayment($invoiceId, float $amountToApply, BulkPayment $bulkPayment): array
    {
        $invoice = WaterBillInvoice::with('tenant')->findOrFail($invoiceId);

        // Create the water payment record
        $payment = WaterPayment::create([
            'amount' => $amountToApply,
            'paid_at' => $bulkPayment->payment_date,
            'payment_method' => $bulkPayment->payment_method,
            'reference_number' => $bulkPayment->transaction_reference,
            'tenant_id' => $invoice->tenant_id,
            'payment_receipt' => null,
            'water_bill_invoice_id' => $invoice->id,
        ]);

        // Recalculate totals after payment
        $totalPaid = $invoice->payments()->sum('amount');
        $invoiceAmount = $invoice->amount;

        // Determine status
        if ($totalPaid < $invoiceAmount) {
            $status = PaymentStatusEnum::PARTIALLY_PAID->value;
        } elseif ($totalPaid == $invoiceAmount) {
            $status = PaymentStatusEnum::PAID->value;
        } else {
            $status = PaymentStatusEnum::OVER_PAID->value;
        }

        // Update invoice
        $invoice->update([
            'paid_amount' => $totalPaid,
            'status' => $status,
        ]);

        // Link bulk payment to water invoice
        $bulkPayment->waterInvoices()->attach($invoice->id, [
            'payment_id' => $payment->id,
            'amount_applied' => $amountToApply,
            'applied_by' => auth()->id(),
        ]);

        // Update bulk payment applied amount
        $bulkPayment->applied_amount += $amountToApply;
        $bulkPayment->save();

        // Send SMS notification
        $this->sendPaymentNotification($invoice, $amountToApply, 'water');

        return [
            'invoice' => $invoice,
            'payment' => $payment,
            'amount' => $amountToApply,
            'type' => 'water'
        ];
    }

    /**
     * Send payment notification to tenant
     */
    protected function sendPaymentNotification($invoice, float $amount, string $type)
    {
        try {
            $tenant = $invoice->tenant;
            $tenant->refresh();

            $invoiceId = $type === 'rent' ? $invoice->invoice_id : $invoice->id;

            $paymentData = [
                'tenant_name' => $tenant->name,
                'amount' => setting('currency_symbol') . ' ' . number_format($amount, 2),
                'receipt_number' => $invoiceId,
                'balance' => setting('currency_symbol') . ' ' . number_format($tenant->outstanding_balance ?? 0, 2),
                'type' => $type,
            ];

            $this->smsService->sendNotification(
                type: NotificationType::PAYMENT_RECEIVED->value,
                data: $paymentData,
                phoneNumber: $tenant->phone_number
            );
        } catch (\Exception $e) {
            Log::warning('SMS notification failed for ' . $type . ' invoice ' . $invoice->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Send payment cancellation notification to tenant
     */
    protected function sendPaymentCancellationNotification($invoice, float $amount, string $type)
    {
        try {
            $tenant = $invoice->tenant;
            $tenant->refresh();

            $invoiceId = $type === 'rent' ? $invoice->invoice_id : $invoice->id;

            $paymentData = [
                'tenant_name' => $tenant->name,
                'amount' => setting('currency_symbol') . ' ' . number_format($amount, 2),
                'receipt_number' => $invoiceId,
                'balance' => setting('currency_symbol') . ' ' . number_format($tenant->outstanding_balance ?? 0, 2),
                'type' => $type,
            ];

            $this->smsService->sendNotification(
                type: NotificationType::PAYMENT_CANCELLATION->value,
                data: $paymentData,
                phoneNumber: $tenant->phone_number
            );
        } catch (\Exception $e) {
            Log::warning('SMS notification failed for ' . $type . ' invoice ' . $invoice->id . ': ' . $e->getMessage());
        }
    }
}