<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class PropertyController extends Controller
{

    public function index()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_property')), 403);
        if (\request()->ajax()) {
            $properties = Property::query()
                ->with('lease.tenant:id,name', 'landlord:id,name', 'caretaker:id,name')
                ->with('address')
                ->select('properties.*')
                ->withCount('houses')
                ->latest('id');


            return DataTables::of($properties)
                ->filter(function ($query) {
                    if (request()->filled('status_filter')) {
                        $query->where('status', request()->get('status_filter'));
                    }
                }, true)
                ->addIndexColumn()
                ->addColumn('actions', function ($property) {
                    return view('admin.property.partials.actions', compact('property'));
                })
                ->addColumn('status', function ($property) {
                    return view('admin.property.partials.status', compact('property'));
                })
                ->addColumn('tenant', function ($property) {
                    return $property->lease->tenant->name ?? 'N/A';
                })
                ->addColumn('details', function ($property) {
                    return view('admin.property.partials.details', compact('property'));
                })
                ->addColumn('landlord', function ($property) {
                    return $property->landlord->name ?? 'N/A';
                })
                ->addColumn('caretaker', function ($property) {
                    return $property->caretaker->name ?? 'N/A';
                })
                ->addColumn('address', function ($property) {
                    return $property->address->city . ', ' . $property->address->state;
                })
                ->rawColumns(['actions', 'status', 'details'])
                ->make(true);
        }

        return view('admin.property.index');
    }


    public function create()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.create_property')), 403);
        //extract type from the request
        $type = request()->get('type');
        return view('admin.property.create', compact('type'));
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
        abort_unless(auth()->user()->can(config('permission.permissions.read_property')), 403);
        $property = Property::with('address', 'lease')->findOrFail($id);
        return view('admin.property.show', compact('property'));
    }


    public function edit($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.update_property')), 403);
        $property = Property::findOrFail($id);
        return view('admin.property.edit', compact('id'));
    }


    public function destroy($id)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.delete_property')), 403);
        $property = Property::findOrFail($id);

        //transaction
        DB::transaction(function () use ($property) {
            $property->leases()->delete();
            $property->houses()->delete();
            $property->delete();
        });


        return redirect()->back()->with('success', __('Property deleted successfully'));
    }
}
