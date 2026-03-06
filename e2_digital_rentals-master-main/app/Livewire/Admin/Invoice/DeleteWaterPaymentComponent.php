<?php

namespace App\Livewire\Admin\Invoice;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Models\WaterPayment;
use App\Models\WaterBillInvoice;
use App\Services\SmsNotificationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class DeleteWaterPaymentComponent extends Component
{
    protected $smsService;
    public ?WaterPayment $payment = null;

    public function mount(SmsNotificationService $smsService): void
    {
        $this->smsService = $smsService;
    }

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.invoice.delete-water-payment-component');
    }

    #[On('deleteWaterPayment')]
    public function deleteWaterPayment($id): void
    {
        $this->payment = WaterPayment::findOrFail($id);
        $this->dispatch('openDeleteWaterPaymentModal');
    }

    public function resetAll(): void
    {
        $this->payment = null;
    }

    public function submit(): void
    {
        $invoice = null;
        $amount = 0.0;
        DB::transaction(function () use (&$invoice, &$amount) {
            //check if the payment has been paid
            $invoice = WaterBillInvoice::find($this->payment->water_bill_invoice_id);
            Log::info('Invoice Found',[
                'invoice_id' => $invoice->id,
                'amount_paid' => $invoice->paid_amount,
            ]); 
            if ($invoice) {
                $invoice->update([
                    'paid_amount' => max(0, $invoice->paid_amount - $this->payment->amount),
                ]);
                if($invoice->paid_amount == 0){
                    $invoice->status = PaymentStatusEnum::PENDING;
                } elseif ($invoice->paid_amount < $invoice->amount) {
                    $invoice->status = PaymentStatusEnum::PARTIALLY_PAID;
                } else {
                    $invoice->status = PaymentStatusEnum::PAID;
                }
                $invoice->save();
            }
            Log::info('Updated Invoice Amount Paid', [
                    'invoice_id' => $invoice->id,
                    'new_amount_paid' => $invoice->paid_amount,
                ]);
            if ($this->payment) {
                $amount = $this->payment->amount;
                Log::info('Payment Amount to be Deducted', [
                    'payment_id' => $this->payment->id,
                    'amount' => $amount,
                ]);    
            }

            $amount = $this->payment->amount;
            $this->payment->delete();
            Log::info('Invoice status',[
                'status' => $invoice->status,
            ]);
        });
        $this->dispatch('closeDeleteWaterPaymentModal');
        $this->dispatch('refreshTable');
        if ($invoice) {
            $this->sendPaymentCancellationNotification($invoice, $amount, 'water');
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

            $invoiceId = $invoice->id;

            $paymentData = [
                'tenant_name' => $tenant->name,
                'amount' => setting('currency_symbol') . ' ' . number_format($amount, 2),
                'receipt_number' => $invoiceId,
                'balance' => setting('currency_symbol') . ' ' . number_format($tenant->outstanding_balance ?? 0, 2),
                'type' => $type,
            ];
            app(SmsNotificationService::class)->sendNotification(
                type: NotificationType::PAYMENT_CANCELLATION->value,
                data: $paymentData,
                phoneNumber: $tenant->phone_number
            );

        } catch (\Exception $e) {
            Log::warning('SMS notification failed for ' . $type . ' invoice ' . $invoice->id . ': ' . $e->getMessage());
        }
    }
}
