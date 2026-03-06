<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\WaterPayment;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PaymentsController extends Controller
{
    public function index()
    {

        abort_unless(auth()->user()->can(config('permission.permissions.read_payments')), 403);

        if (\request()->ajax()) {
            // Fetch rent payments
            $rentPayments = Payment::with(['tenant', 'invoice.property', 'invoice.house'])
                ->when(request()->filled('from_date') && request()->filled('to_date'), function ($query) {
                    $query->whereBetween('paid_at', [request()->get('from_date'), request()->get('to_date')]);
                })
                ->when(request()->filled('status'), function ($query) {
                    $query->where('status', request()->get('status'));
                })
                ->latest()
                ->get()
                ->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'type' => 'rent',
                        'tenant_id' => $payment->tenant_id,
                        'tenant_name' => $payment->tenant?->name ?? 'N/A',
                        'property_name' => $payment->invoice?->property?->name,
                        'house_name' => $payment->invoice?->house?->name,
                        'paid_at' => $payment->paid_at,
                        'amount' => $payment->amount,
                        'payment_method' => $payment->payment_method,
                        'reference_number' => $payment->reference_number,
                        'status' => $payment->status,
                        'invoice_id' => $payment->invoice_id,
                        'model' => $payment
                    ];
                });

            // Fetch water payments
            $waterPayments = WaterPayment::with(['invoice.property', 'invoice.house', 'invoice.tenant'])
                ->when(request()->filled('from_date') && request()->filled('to_date'), function ($query) {
                    $query->whereBetween('paid_at', [request()->get('from_date'), request()->get('to_date')]);
                })
                ->when(request()->filled('status'), function ($query) {
                    $query->where('status', request()->get('status'));
                })
                ->latest()
                ->get()
                ->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'type' => 'water',
                        'tenant_id' => $payment->invoice?->tenant_id,
                        'tenant_name' => $payment->invoice?->tenant?->name ?? 'N/A',
                        'property_name' => $payment->invoice?->property?->name,
                        'house_name' => $payment->invoice?->house?->name,
                        'paid_at' => $payment->paid_at,
                        'amount' => $payment->amount,
                        'payment_method' => $payment->payment_method,
                        'reference_number' => $payment->reference_number,
                        'status' => $payment->status,
                        'invoice_id' => $payment->water_bill_invoice_id,
                        'model' => $payment
                    ];
                });

            // Merge and sort by date
            $allPayments = $rentPayments->concat($waterPayments)
                ->sortByDesc('paid_at')
                ->values();

            return DataTables::of($allPayments)
                ->addIndexColumn()
                ->addColumn('type_badge', function ($payment) {
                    return view('admin.payments.partials.type_badge', ['type' => $payment['type']])->render();
                })
                ->addColumn('tenant', function ($payment) {
                    return $payment['tenant_name'];
                })
                ->addColumn('property', function ($payment) {
                    return $payment['property_name'];
                })
                ->addColumn('house', function ($payment) {
                    return $payment['house_name'];
                })
                ->editColumn('paid_at', function ($payment) {
                    return $payment['paid_at']?->format('d M Y');
                })
                ->editColumn('amount', function ($payment) {
                    return setting('currency_symbol') . ' ' . number_format($payment['amount'], 2);
                })
                ->editColumn('reference_number', function ($payment) {
                    return view('admin.payments.partials.payment_reference', ['payment' => $payment['model']])->render();
                })
                ->editColumn('status', function ($payment) {
                    return view('admin.payments.partials.status', ['payment' => $payment['model']])->render();
                })
                ->addColumn('actions', function ($payment) {
                    // Only show actions for rent payments
                    if ($payment['type'] === 'rent') {
                        return view('admin.payments.partials.actions', [
                            'payment' => $payment['model'],
                            'type' => $payment['type']
                        ])->render();
                    }
                    else if ($payment['type'] === 'water') {
                        return view('admin.water_payments.partials.action', [
                            'payment' => $payment['model'],
                            'type' => $payment['type']
                        ])->render();
                    }
                    return ''; // No actions for other payment types
                })
                ->addColumn('invoice_link', function ($payment) {
                    return view('admin.payments.partials.invoice_link', [
                        'payment' => $payment['model'],
                        'type' => $payment['type'],
                        'invoice_id' => $payment['invoice_id']
                    ])->render();
                })
                ->rawColumns(['type_badge', 'reference_number', 'status', 'actions', 'invoice_link'])
                ->make(true);
        }
        
        return view('admin.payments.index');

    }


}
