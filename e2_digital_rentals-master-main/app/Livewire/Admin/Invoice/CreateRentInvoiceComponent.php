<?php

namespace App\Livewire\Admin\Invoice;

use App\Enums\PaymentStatusEnum;
use App\Models\House;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CreateRentInvoiceComponent extends Component
{
    use LivewireAlert;

    public $tenant_id;
    public $property_id;
    public $house_id;
    public $lease_id;
    public $amount;
    public $bills_amount = 0;
    public $invoice_date;
    public $bills = [];

    protected $rules = [
        'tenant_id' => 'required|exists:users,id',
        'property_id' => 'required|exists:properties,id',
        'house_id' => 'required|exists:houses,id',
        'lease_id' => 'nullable|exists:leases,id',
        'amount' => 'required|numeric|min:0.01',
        'bills_amount' => 'nullable|numeric|min:0',
        'invoice_date' => 'required|date',
    ];

    public function render(): Application|Factory|View
    {
        $tenants = User::role('tenant')->select('id', 'name')->get();
        $properties = Property::select('id', 'name')->get();
        $houses = collect();
        
        if ($this->property_id) {
            $houses = House::where('property_id', $this->property_id)->select('id', 'name')->get();
        }

        return view('livewire.admin.invoice.create-rent-invoice-component', compact('tenants', 'properties', 'houses'));
    }

    public function updatedPropertyId($value)
    {
        $this->property_id = $value;
        $this->house_id = null;
        $this->tenant_id = null;
        $this->lease_id = null;
        $this->amount = null;
    }

    public function updatedHouseId($value)
    {
        $this->house_id = $value;
        $this->tenant_id = null;
        $this->lease_id = null;

        if ($this->house_id) {
            // Find active lease for this house
            $lease = Lease::where('house_id', $this->house_id)
                ->where(function ($query) {
                    $query->where('end_date', '>=', now())
                        ->orWhereNull('end_date');
                })
                ->latest('created_at')
                ->first();
            
            if ($lease) {
                $this->lease_id = $lease->id;
                $this->tenant_id = $lease->tenant_id;
                // Set amount as suggestion but user can change it
                $this->amount = $lease->rent;
                $this->bills_amount = 0;
            }
        }
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $invoice = Invoice::create([
                    'tenant_id' => $this->tenant_id,
                    'property_id' => $this->property_id,
                    'house_id' => $this->house_id,
                    'lease_id' => $this->lease_id,
                    'amount' => $this->amount,
                    'bills_amount' => $this->bills_amount ?? 0,
                    'invoice_date' => $this->invoice_date,
                    'bills' => $this->bills,
                    'status' => PaymentStatusEnum::PENDING,
                ]);

                $this->alert('success', 'Invoice Created Successfully', [
                    'position' => 'top',
                    'timer' => 3000,
                    'toast' => true,
                ]);

                $this->dispatch('refreshTable');
                $this->dispatch('closeInvoiceModal');
                $this->reset();
            });
        } catch (\Exception $e) {
            $this->alert('error', 'Error creating invoice: ' . $e->getMessage(), [
                'position' => 'top',
                'timer' => 3000,
                'toast' => true,
            ]);
        }
    }

    public function resetForm()
    {
        $this->reset();
    }

    #[\Livewire\Attributes\On('resetInvoiceForm')]
    public function handleResetInvoiceForm()
    {
        $this->reset();
    }
}
