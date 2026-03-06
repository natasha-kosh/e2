<?php

namespace App\Http\Controllers\Admin;

use App\Enums\HouseStatusEnum;
use App\Enums\PropertyStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class LeaseController extends Controller
{

    public function index()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_lease')), 403);
        if (\request()->ajax()) {
            $leases = Lease::query()
                ->with('tenant:id,name', 'property:id,name', 'house:id,name','bills')
                ->select('leases.*')
                ->withSum('bills', 'amount')

                ->latest('id');

            return DataTables::of($leases)
                ->filter(function ($query) {

                    if (request()->filled('property_filter')) {
                        $query->where('property_id', request()->get('property_filter'));
                    }

                }, true)
                ->addIndexColumn()
                ->addColumn('actions', function ($lease) {
                    return view('admin.lease.partials.actions', compact('lease'));
                })
                ->addColumn('tenant', function ($lease) {
                    return $lease->tenant->name;
                })
                ->addColumn('property', function ($lease) {
                    return $lease->property->name;
                })
                ->addColumn('house', function ($lease) {
                    return $lease->house->name;
                })
                ->addColumn('rent_and_bills', function ($lease) {
                    return view('admin.lease.partials.rent_and_bills', compact('lease'));
                })
                ->editColumn('rent', function ($lease) {
                    return @setting('currency_symbol') . ' ' . number_format($lease->rent, 2);
                })
                ->editColumn('rent_cycle', function ($lease) {
//                    return $lease->rent_cycle . ' ' . ($lease->rent_cycle > 1 ? __('months') : __('month'));
                    return $lease->rent_cycle . ' ' . __($lease->rent_cycle > 1 ? 'months' : 'month');
                })
                ->editColumn('start_date', function ($lease) {
                    return $lease->start_date->format('M d, Y');
                })
//                ->editColumn('last_invoice_date', function ($lease) {
//                    return $lease->last_invoice_date?->format('M d, Y');
//                })
                ->editColumn('last_invoice_date', function ($lease) {
                    return view('admin.lease.partials.lease_dates', compact('lease'));
                })
                ->rawColumns(['actions', 'rent_and_bills', 'last_invoice_date'])
                ->toJson();
        }

        $properties = Property::orderBy('name')->pluck('name', 'id');
        return view('admin.lease.index', compact('properties'));
    }


    public function create()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.create_lease')), 403);
        $tenant_id = request()->get('tenant_id');
        return view('admin.lease.create', compact('tenant_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_lease')), 403);
        $lease = Lease::withTrashed()
            ->with('tenant:id,name', 'property:id,name', 'house:id,name', 'bills')
            ->findOrFail($id);
        return view('admin.lease.show', compact('lease'));
    }


    public function edit($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.update_lease')), 403);
        //restrict trash and draft lease from editing
        $lease = Lease::findOrFail($id);
        return view('admin.lease.edit', compact('id'));
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.delete_lease')), 403);
        $lease = Lease::with('tenant', 'property', 'house')->findOrFail($id);
        DB::transaction(function () use ($lease) {
            if ($lease->house_id != null) {
                $lease->house()->update([
                    'is_vacant' => true,
                    'status' => HouseStatusEnum::VACANT
                ]);
            } else {
                $lease->property()->update([
                        'is_vacant' => true,
                        'status' => PropertyStatusEnum::VACANT
                    ]
                );
            }

            $lease->delete();

             
            /**
             * Error: A notification is sent by email when the lease is terminated. Since the mail
             *   service has not been set up line is breaks the code
             * Solution: Introudce an environment variable in the .env file that is set to false this will
             *   prevent sending an email unless the mail service is set up
             */
            if (env('SEND_NOTIFICATIONS')) {
                $lease->tenant->notify(new \App\Notifications\TenantLeaseTerminatedNotification());
            }
        });

        // Define the success message based on the condition
        if (env('SEND_NOTIFICATIONS')) {
            $message = __('Lease terminated successfully.Terminated leases can be found in the lease history section.');
        } else {
              $message = __('Lease terminated successfully.');
        }

        // Return the redirect with the message
        return redirect()->route('admin.leases.index')->with('success', $message);

    }
}
