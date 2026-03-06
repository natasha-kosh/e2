<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use PDF;
use Yajra\DataTables\DataTables;

//use Barryvdh\DomPDF\Facade\Pdf;

class RentInvoiceController extends Controller
{

    public function index()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_rent_invoice')), 403);
        if (\request()->ajax()) {
            $invoices = Invoice::query()
                ->with(['tenant:id,name', 'property:id,name', 'house:id,name'])
                ->latest('invoice_date')
                ->select('invoices.*')
                ->withSum('verified_payments', 'amount');

            return DataTables::of($invoices)
                ->addColumn('actions', function ($invoice) {
                    return view('admin.invoice.rent.partials.actions', compact('invoice'));
                })
                ->editColumn('invoice_date', function ($invoice) {
                    return $invoice->invoice_date?->format('d M, Y');
                })
                ->addColumn('total_amount', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->amount + $invoice->bills_amount, 2);
                })
                ->addColumn('paid_amount', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->verified_payments_sum_amount, 2);
                })
                ->editColumn('status', function ($invoice) {
                    return view('admin.invoice.rent.partials.status', compact('invoice'));
                })
                ->addColumn('property', function ($invoice) {
                    return $invoice->property?->name;
                })
                ->addColumn('house', function ($invoice) {
                    return $invoice->house?->name;
                })
                // ->addColumn('balance', function ($invoice) {
                //     return @setting('currency_symbol') . ' '
                //         . number_format(($invoice->amount + $invoice->bills_amount) - $invoice->verified_payments_sum_amount, 2);
                // })
                ->addColumn('tenant', function ($invoice) {
                    return $invoice->tenant->name;
                })
                // ->addColumn('service_fee', function ($invoice) {
                //     $pendingWater = \DB::table('water_bill_invoices')
                //         ->where('tenant_id', $invoice->tenant_id)
                //         ->where('status', 'pending')
                //         ->sum('amount');
                //     return @setting('currency_symbol') . ' ' . number_format($pendingWater, 2);
                // })


                //Refactor balance calculation
                ->addColumn('service_fee', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->pending_service_fee, 2);
                })
                ->addColumn('balance', function ($invoice) {
                    $balance = ($invoice->amount + $invoice->bills_amount + $invoice->pending_service_fee)
                        - $invoice->verified_payments_sum_amount;
                    return @setting('currency_symbol') . ' ' . number_format($balance, 2);
                })


                ->rawColumns(['actions', 'status'])
                //                ->setRowClass('nk-tb-item')
                ->make(true);

        }

        return view('admin.invoice.rent.index');
    }

    public function show($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_rent_invoice')), 403);
        $invoice = Invoice::query()
            ->with('tenant:id,name,email,phone,address', 'property:id,name', 'house:id,name', 'verified_payments', 'cancelled_payments', 'pending_payments')
            ->findOrFail($id);

        return view('admin.invoice.rent.show', compact('invoice'));
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.update_rent_invoice')), 403);

        return view('admin.invoice.rent.edit', ['invoice_id' => $id]);

    }

    public function print($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_rent_invoice')), 403);
        $invoice = Invoice::query()
            ->with('tenant:id,name,email,phone,address', 'property:id,name', 'house:id,name', 'verified_payments', 'cancelled_payments', 'pending_payments')
            ->findOrFail($id);
        $pdf = PDF::loadView('admin.invoice.rent.print', compact('invoice'));

        // $invoice_name = tenant_name_invoice_id rent invoice.pdf
        $invoice_name = $invoice->tenant->name . '_' . $invoice->invoice_id . ' rent invoice.pdf';
        return $pdf->stream($invoice_name);
    }
}
