<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

//use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PDF;
use Yajra\DataTables\DataTables;

class InvoicesController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $invoices = Invoice::query()
                ->with(['property:id,name', 'house:id,name'])
                ->where('tenant_id', auth()->id())
                ->latest('invoice_date')
                ->select('invoices.*');

            return DataTables::of($invoices)
                ->addColumn('actions', function ($invoice) {
                    return view('tenant.invoices.partials.actions', compact('invoice'));
                })
                ->editColumn('invoice_date', function ($invoice) {
                    return $invoice->invoice_date?->format('d M, Y');
                })
                ->editColumn('amount', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->amount + $invoice->bills_amount, 2);
                })
                ->editColumn('paid_amount', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->balance_paid, 2);
                })
                // ->addColumn('balance', function ($invoice) {
                //     return @setting('currency_symbol') . ' ' . number_format(($invoice->balance_due), 2);
                // })
                //Recalculate the balance
                ->addColumn('balance', function ($invoice) {
                    // current rent invoice balance (assuming already considers paid)
                    $rentBalance = $invoice->balance_due;

                    // pending + partial water invoices balance
                    $pendingWater = \DB::table('water_bill_invoices')
                        ->where('tenant_id', $invoice->tenant_id)
                        ->whereIn('status', ['pending', 'partially_paid'])
                        ->sum(\DB::raw('amount - paid_amount'));

                    $totalBalance = $rentBalance + $pendingWater;

                    return @setting('currency_symbol') . ' ' . number_format($totalBalance, 2);
                })


                ->editColumn('status', function ($invoice) {
                    return view('tenant.invoices.partials.status', compact('invoice'));
                })
                ->addColumn('property', function ($invoice) {
                    return $invoice->property->name;
                })
                ->addColumn('house', function ($invoice) {
                    return $invoice->house->name;
                })
                // ->addColumn('service_fee', function ($invoice) {
                //     $pendingWater = \DB::table('water_bill_invoices')
                //         ->where('tenant_id', $invoice->tenant_id)
                //         ->where('status', 'pending')
                //         ->sum('amount');
                //     return @setting('currency_symbol') . ' ' . number_format($pendingWater, 2);
                // })
                ->addColumn('service_fee', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->pending_service_fee, 2);
                })

                ->rawColumns(['actions', 'status'])
                ->setRowClass('nk-tb-item')
                ->make(true);

        }
        return view('tenant.invoices.index');
    }


    public function show($id)
    {
        $invoice = Invoice::with('payments')
            ->where('tenant_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();
        $pdf = Pdf::loadView('tenant.invoices.show', compact('invoice'));
        $invoice_name = 'invoice_' . auth()->user()->name . '_' . $invoice->id . '.pdf';
        return $pdf->stream($invoice_name);
    }


}
