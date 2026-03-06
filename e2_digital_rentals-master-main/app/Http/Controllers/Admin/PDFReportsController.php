<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\LandlordRemittance;
use App\Models\Payment;
use App\Models\WaterBillInvoice;
use App\Models\WaterPayment;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use PDF;

class PDFReportsController extends Controller
{
    public function landlordIncomePdf($landlordId, $startDate, $endDate)
    {
        // Get the data
        $landlord = User::findOrFail($landlordId);
        $expenses = Expense::query()
            ->with('property:id,name', 'house:id,name', 'category')
            ->whereBetween('incurred_on', [$startDate, $endDate])
            ->where('landlord_id', $landlordId)
            ->get();
        $this->rentPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('landlord_id', $landlordId)
            ->get();

        $this->waterPayments = WaterPayment::query()
            ->with(['invoice.property', 'invoice.house'])
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->whereHas('invoice.property', function ($q) use ($landlordId) {
                $q->where('landlord_id', $landlordId);
            })
            ->get();
        $summary = [];
        foreach ($this->rentPayments as $r) {
            $unit = $r->house->name ?? 'Unknown';
            $commission = $r->commission;
            $property = $r->property->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [     
                    'unit' => $unit,
                    'property' => $property,
                    'commission' => $commission,
                    'landlord_commission' => 0,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['rent'] += $r->amount;
            $summary[$unit]['landlord_commission'] += $r->amount * ($r->commission / 100);

        }
        foreach ($this->waterPayments as $w) {
            $unit = $w->invoice->house->name ?? 'Unknown';
            $property = $w->invoice->property->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [
                    'unit' => $unit,
                    'property' => $property,
                    'commission' => 0,
                    'landlord_commission' => 0,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['water'] += $w->amount;
        }
        $paymentsSummary = collect(array_values($summary));

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'landlord' => $landlord,
            'expenses' => $expenses,
            'paymentsSummary' => $paymentsSummary,
            'total_rent' => $paymentsSummary->sum('rent'),
            'total_water' => $paymentsSummary->sum('water'),
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.landlord-report-template', $data);

        return $pdf->stream('landlord-report-' . $landlord->name . '.pdf');

    }

    public function propertyIncomePdf($propertyId, $startDate, $endDate)
    {
        $property = Property::findOrFail($propertyId);
        $expenses = Expense::query()
            ->with('house:id,name', 'category')
            ->whereBetween('incurred_on', [$startDate, $endDate])
            ->where('property_id', $propertyId)
            ->get();

        $rentPayments = Payment::query()
            ->with('house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('property_id', $propertyId)
            ->get();

        $waterPayments = WaterPayment::query()
            ->with(['invoice.house:id,name'])
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->whereHas('invoice', function ($q) use($propertyId) {
                $q->where('property_id', $propertyId);
            })
            ->get();
        $summary = [];
        foreach ($rentPayments as $r) {
            $unit = $r->house->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [
                    'unit' => $unit,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['rent'] += $r->amount;
        }

        foreach ($waterPayments as $w) {
            $unit = $w->invoice->house->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [
                    'unit' => $unit,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['water'] += $w->amount;
        }
        $paymentsSummary = collect(array_values($summary));
        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'property' => $property,
            'expenses' => $expenses,
            'paymentsSummary' => $paymentsSummary,
            'total_rent' => $paymentsSummary->sum('rent'),
            'total_water' => $paymentsSummary->sum('water'),
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.property-income-report-template', $data);

        return $pdf->stream('property-income-report-' . $property->name . '.pdf');
        //return view('admin.reports.pdfs.property-income-report-template', $data);


    }

    public function companyIncomePdf($startDate, $endDate)
    {
        //get payments for the selected month and year and landlord
        $payments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::PAID)
            ->get();

        //get expenses for the selected month and year and landlord
        // $expenses = Expense::query()
        //     ->with('property:id,name', 'house:id,name', 'category')
        //     ->whereBetween('incurred_on', [$startDate, $endDate])
        //     ->whereNull('landlord_id')
        //     ->get();

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            // 'expenses' => $expenses,
            'payments' => $payments
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.company-income-report-template', $data);

        return $pdf->stream('income-tax-report.pdf');
    }

    public function landlordExpensesPdf($landlordId, $startDate, $endDate)
    {
        $landlord = User::findOrFail($landlordId);
        $expenses = Expense::query()
            ->with('category')
            ->where('landlord_id', $landlordId)
            ->whereBetween('incurred_on', [$startDate, $endDate])
            ->get();

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'landlord' => $landlord,
            'expenses' => $expenses
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.landlord-expenses-report-template', $data);

        return $pdf->stream('landlord-expenses-report-' . $landlord->name . '.pdf');

    }

    public function companyExpensesPdf($startDate, $endDate)
    {
        $expenses = Expense::query()
            ->with('category')
            ->whereNull('landlord_id')
            ->whereBetween('incurred_on', [$startDate, $endDate])
            ->get();

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'expenses' => $expenses
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.company-expenses-report-template', $data);

        return $pdf->stream('company-expenses-report.pdf');

    }

    public function tenantPaymentsPdf($tenantId, $startDate, $endDate)
    {
        $tenant = User::findOrFail($tenantId);
        $approvedPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('tenant_id', $tenantId)
            ->get();

        $pendingPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::PENDING)
            ->where('tenant_id', $tenantId)
            ->get();

        $cancelledPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('status', PaymentStatusEnum::CANCELLED)
            ->where('tenant_id', $tenantId)
            ->get();

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'tenant' => $tenant,
            'approvedPayments' => $approvedPayments,
            'pendingPayments' => $pendingPayments,
            'cancelledPayments' => $cancelledPayments
        ];

        $pdf = PDF::loadView('admin.reports.pdfs.tenant-payment-report-template', $data);

        return $pdf->stream('tenant-payments-report-' . $tenant->name . '.pdf');

    }

    public function rentPaymentReceiptPdf(string $paymentId = null)
    {

        //get type from route parameter
        $print_type = request()->get('print_type');

        $payment = Payment::with(['tenant', 'property', 'house', 'invoice', 'recordedBy'])->findOrFail($paymentId);

        if ($print_type == 'a4') {
            $pdf = PDF::loadView('admin.reports.pdfs.payment-receipt-a4', compact('payment'));
            return $pdf->stream('payment-receipt-a4.pdf');
        } elseif ($print_type == '80mm') {
            $pdf = PDF::loadView('admin.reports.pdfs.payment-receipt', compact('payment'),[],[
                'format' => [80, 220],
            ]);
            return $pdf->stream('payment-receipt.pdf');
        } else {
            return view('admin.reports.pdfs.payment-receipt', compact('payment'));
        }

    }

    public function waterPaymentReceiptPdf(string $paymentId = null)
    {
        $print_type = request()->get('print_type');

        $payment = WaterPayment::with(['invoice.tenant', 'invoice.property', 'invoice.house'])->findOrFail($paymentId);

        if ($print_type == 'a4') {
            $pdf = PDF::loadView('admin.reports.pdfs.water-payment-receipt-a4', compact('payment'));
            return $pdf->stream('water-payment-receipt-a4.pdf');
        } elseif ($print_type == '80mm') {
            $pdf = PDF::loadView('admin.reports.pdfs.water-payment-receipt', compact('payment'), [], [
                'format' => [80, 220],
            ]);
            return $pdf->stream('water-payment-receipt.pdf');
        } else {
            return view('admin.reports.pdfs.water-payment-receipt', compact('payment'));
        }
    }

    public function remittanceReceiptPdf(string $remittanceId)
    {
        $remittance = LandlordRemittance::with('landlord')->findOrFail($remittanceId);

        $pdf = PDF::loadView('admin.reports.pdfs.landlord-remittance-receipt', compact('remittance'));

        $landlord_name = $remittance->landlord?->name;
        return $pdf->stream('landlord-remittance-receipt-' . $landlord_name . '.pdf');

    }

    public function outstandingPaymentsPdf()
    {
        // Rent invoices query
        $rentInvoices = Invoice::query()
            ->with(['tenant:id,name', 'property:id,name', 'house:id,name'])
            ->whereIn('status', [PaymentStatusEnum::PARTIALLY_PAID, PaymentStatusEnum::PENDING, PaymentStatusEnum::OVERDUE])
            ->select(
                'invoices.id',
                'invoices.invoice_id',
                'invoices.tenant_id',
                'invoices.property_id',
                'invoices.house_id',
                'invoices.amount',
                'invoices.bills_amount',
                DB::raw('(invoices.amount + invoices.bills_amount - COALESCE((SELECT SUM(amount) FROM payments WHERE payments.invoice_id = invoices.id AND payments.status = "paid"), 0)) as balance_due'),
                'invoices.status',
                'invoices.created_at',
                DB::raw("'rent' as invoice_type")
            );

        // Apply date filter to rent invoices if provided
        if (request()->filled('date_from') && request()->filled('date_to')) {
            $rentInvoices = $rentInvoices->whereBetween('invoices.created_at', [request()->get('date_from'), request()->get('date_to')]);
        }

        // Water bills invoices query
        $waterInvoices = WaterBillInvoice::query()
            ->with(['tenant:id,name', 'property:id,name', 'house:id,name'])
            ->whereIn('status', [PaymentStatusEnum::PARTIALLY_PAID, PaymentStatusEnum::PENDING, PaymentStatusEnum::OVERDUE])
            ->select(
                'water_bill_invoices.id',
                'water_bill_invoices.id as invoice_id',
                'water_bill_invoices.tenant_id',
                'water_bill_invoices.property_id',
                'water_bill_invoices.house_id',
                'water_bill_invoices.amount',
                DB::raw('0 as bills_amount'),
                DB::raw('(water_bill_invoices.amount - COALESCE(water_bill_invoices.paid_amount, 0)) as balance_due'),
                'water_bill_invoices.status',
                'water_bill_invoices.created_at',
                DB::raw("'water' as invoice_type")
            );

        // Apply date filter to water invoices if provided
        if (request()->filled('date_from') && request()->filled('date_to')) {
            $waterInvoices = $waterInvoices->whereBetween('water_bill_invoices.created_at', [request()->get('date_from'), request()->get('date_to')]);
        }

        $invoices = $waterInvoices->union($rentInvoices)->latest('created_at')->get();

        $pdf = PDF::loadView('admin.reports.pdfs.outstanding-payments-pdf', compact('invoices'));
        return $pdf->stream('outstanding-payments-' . now()->format('Y-m-d') . '.pdf');
    }
}
