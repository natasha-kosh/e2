<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\WaterBillInvoice;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function landlordIncome()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.landlord-income');

    }

    public function propertyIncome()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.property-income');

    }

    public function companyIncome()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.company-income');
    }

    public function outstandingPayments()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        if (\request()->ajax()) {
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
                )
                ->union($rentInvoices);

            $invoices = $waterInvoices->latest('created_at');

            return DataTables::of($invoices)
                ->filter(function ($query) {
                    if (request()->filled('date_from') && request()->filled('date_to')) {
                        $query->whereBetween('created_at', [request()->get('date_from'), request()->get('date_to')]);
                    }
                }, true)
                ->addIndexColumn()
                ->addColumn('invoice_type', function ($invoice) {
                    $badge = $invoice->invoice_type === 'rent' 
                        ? '<span class="badge badge-sm badge-dot has-bg bg-primary d-inline-flex align-items-center">Rent</span>'
                        : '<span class="badge badge-sm badge-dot has-bg bg-info d-inline-flex align-items-center">Water</span>';
                    return $badge;
                })
                ->editColumn('invoice_id', function ($invoice) {
                    return view('admin.reports.partials.invoice', compact('invoice'))->render();
                })
                ->addColumn('actions', function ($invoice) {
                    $viewPath = $invoice->invoice_type === 'water' 
                        ? 'admin.invoice.water.actions'
                        : 'admin.invoice.rent.partials.actions';
                    return view($viewPath, compact('invoice'));
                })
                ->editColumn('created_at', function ($invoice) {
                    return $invoice->created_at?->format('d M, Y');
                })
                ->addColumn('balance_due', function ($invoice) {
                    return @setting('currency_symbol') . ' ' . number_format($invoice->amount + $invoice->bills_amount, 2);
                })
                ->editColumn('status', function ($invoice) {
                    return view('admin.invoice.rent.partials.status', compact('invoice'));
                })
                ->addColumn('property', function ($invoice) {
                    return $invoice->property?->name ?? '';
                })
                ->addColumn('house', function ($invoice) {
                    return $invoice->house?->name ?? '';
                })
                ->addColumn('balance', function ($invoice) {
                    return @setting('currency_symbol') . ' '
                        . number_format($invoice->balance_due, 2);
                })
                ->addColumn('tenant', function ($invoice) {
                    return $invoice->tenant?->name ?? 'Archived Tenant';
                })
                ->rawColumns(['actions', 'status', 'invoice_id', 'invoice_type'])
                ->make(true);

        }

        return view('admin.reports.outstanding-payments');
    }
    

    public function landlordExpenses()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.landlord-expenses');

    }

    public function companyExpenses()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.company-expenses');
    }

    public function expiringLeases()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        if (\request()->ajax()) {
            $leases = Lease::query()
                ->with('tenant:id,name', 'property:id,name', 'house:id,name')
                ->select('leases.*')
                ->withSum('bills', 'amount')
                ->latest('id');

            return DataTables::of($leases)
//                ->filter(function ($query) {
//
//                    if (request()->filled('days_left')) {
//                        $query->where('end_date', '<=', now()->addDays(request()->get('days_left')));
//                    } else {
//                        $query->where('end_date', '<=', now()->addDays(7));
//                    }
//                }, true)

                ->filter(function ($query) {
                    if (request()->filled('days_left')) {
                        $daysLeft = (int)request()->get('days_left');
                        $query->where('end_date', '<=', now()->addDays($daysLeft));
                    } else {
                        $query->where('end_date', '<=', now()->addDays(7));
                    }
                }, true)
                ->addIndexColumn()
                ->addColumn('actions', function ($lease) {
                    return view('admin.lease.partials.actions', compact('lease'));
                })
                ->addColumn('tenant', function ($lease) {
                    return $lease->tenant?->name;
                })
                ->addColumn('property', function ($lease) {
                    return $lease->property?->name;
                })
                ->addColumn('house', function ($lease) {
                    return $lease->house?->name;
                })
                ->editColumn('rent_cycle', function ($lease) {
//                    return $lease->rent_cycle . ' ' . ($lease->rent_cycle > 1 ? __('months') : __('month'));
                    return $lease->rent_cycle . ' ' . __($lease->rent_cycle > 1 ? 'months' : 'month');
                })
                ->editColumn('start_date', function ($lease) {
                    return $lease->start_date?->format('d M, Y');

                })
                ->editColumn('end_date', function ($lease) {
                    return $lease->end_date?->format('d M, Y');

                })
                ->rawColumns(['actions', 'rent_and_bills', 'lease_dates'])
                ->toJson();
        }

        return view('admin.reports.expiring-leases');

    }

    public function tenantPayments()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.access_reports')), 403);
        return view('admin.reports.tenant-history');

    }
}
