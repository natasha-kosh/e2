<?php

namespace App\Livewire\Caretaker\WaterReadings;

use App\Models\House;
use App\Models\Property;
use App\Models\WaterReading;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class CreateWaterReadingComponent extends Component
{

    public $properties = [];
    public $houses = [];
    public ?float $previousReading = 0;
    public ?float $currentReading = 0;
    public ?float $unitsConsumed = 0;
    public $readingDate;
    public ?float $costPerUnit = 0;
    public ?float $totalCost = 0;
    public ?float $serviceFee = 0.0;

    public $currentTenant;

    public $propertyId;
    public $houseId;

    public $invoiceDate, $dueDate, $invoiceNotes;

    public function mount(): void
    {
        $this->currentTenant = null;
        $this->properties = Property::select(['name', 'id', 'is_multi_unit'])
                                        ->where('caretaker_id', auth()->id())
                                        ->get();

    }

    public function updatedPropertyId($value): void
    {
        if (empty($value) || $value == '') {
            $this->houses = [];
            $this->currentTenant = null;
            $this->previousReading = 0;
            return;
        }
        $property = Property::with(['houses', 'lease.tenant:id,name'])->find($value);

        if (!$property) {
            $this->houses = [];
            $this->currentTenant = null;
            $this->previousReading = 0;

            return;
        }

        if ($property->is_multi_unit) {
            $this->houses = $property->houses;
            $this->previousReading = 0;
            $this->currentTenant = null;
            $this->houseId = null;

        } else {
            $this->houses = [];
            $this->previousReading = WaterReading::query()
                ->where('property_id', $property->id)
                ->whereNull('house_id')
                ->latest('reading_date')
                ->first()
                ->current_reading ?? 0;

            $this->currentTenant = $property?->lease?->tenant;
        }
    }

    public function updatedHouseId($value): void
    {
        if (empty($value) || $value == '') {
            $this->currentTenant = null;
            $this->previousReading = 0;
            return;
        }
        $house = House::with(['latestWaterReading', 'lease'])->find($value);
        if (!$house) {
            $this->currentTenant = null;
            $this->previousReading = 0;
            return;
        }
        $this->currentTenant = $house->lease?->tenant;
        $this->previousReading = $house->latestWaterReading?->current_reading ?? 0;

    }

    //Triggers to calculate cost to update total cost

    public function updatedPreviousReading(): void
    {
        $this->calculateCost();

    }

    public function updatedCurrentReading(): void
    {
        $this->calculateCost();

    }

    public function updatedCostPerUnit(): void
    {
        $this->calculateCost();

    }

    public function updatedServiceFee(): void
    {
        $this->calculateCost();
    }



    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.caretaker.water-readings.create-water-reading-component');
    }

//    private function calculateCost(): void
//    {
//        $_previousReading = $this->previousReading ?? 0;
//        $_currentReading = $this->currentReading ?? 0;
//        $_costPerUnit = $this->costPerUnit ?? 1;
//
//        $this->unitsConsumed = max(0, $_currentReading - $_previousReading);
//
//        $this->totalCost = $this->unitsConsumed * $_costPerUnit;
//
//
//    }

    private function calculateCost(): void
    {
        // Convert empty strings to 0 and ensure numeric values
        $_previousReading = is_numeric($this->previousReading) ? floatval($this->previousReading) : 0;
        $_currentReading = is_numeric($this->currentReading) ? floatval($this->currentReading) : 0;
        $_costPerUnit = is_numeric($this->costPerUnit) ? floatval($this->costPerUnit) : 0;
        $_serviceFee = is_numeric($this->serviceFee) ? floatval($this->serviceFee) : 0;

        $this->unitsConsumed = max(0, $_currentReading - $_previousReading);
        $this->totalCost = $this->unitsConsumed * $_costPerUnit;

        // total cost = (units * cost per unit) + service fee
        $this->totalCost = $this->unitsConsumed * $_costPerUnit + $_serviceFee;

    }

    public function submit(): void
    {
        //validate
        $this->validate([

            'propertyId' => 'required',
            'houseId' => 'nullable',
            'previousReading' => 'required|numeric|min:0',
            'currentReading' => 'required|numeric|min:0|gte:previousReading',
            'costPerUnit' => 'required',
            'totalCost' => 'required',
            'readingDate' => 'required|date',
            'invoiceDate' => 'required|date',
            'dueDate' => 'nullable|date',
            'serviceFee' => 'required|numeric|min:0',
        ]);


        // Create the water reading record
        DB::transaction(function () {
            $reading = WaterReading::create([
                'reading_date' => $this->readingDate,
                'house_id' => $this->houseId,
                'property_id' => $this->propertyId,
                'current_reading' => $this->currentReading,
                'previous_reading' => $this->previousReading,
                'tenant_id' => $this->currentTenant?->id,
                'consumption' => $this->unitsConsumed,
                'cost_per_unit' => $this->costPerUnit,
                'total_cost' => $this->totalCost,
                'recorded_by' => auth()->user()->id,
                'service_fee' => $this->serviceFee,
            ]);

            $reading->invoice()->create([
                'invoice_date' => $this->invoiceDate,
//                'due_date' => $this->dueDate ?? Carbon::now()->addDays(30),
                'notes' => $this->invoiceNotes,
                'amount' => $this->totalCost,
                'tenant_id' => $this->currentTenant?->id,
                'house_id' => $this->houseId,
                'property_id' => $this->propertyId,
            ]);
        });

        $this->dispatch('closeModal');

    }

    //Clear form fields
    public function resetFields(): void
    {
        $this->currentTenant = null;
        $this->propertyId = null;
        $this->houseId = null;
        $this->previousReading = 0;
        $this->currentReading = 0;
        $this->unitsConsumed = 0;
        $this->costPerUnit = 0;
        $this->totalCost = 0;
        $this->readingDate = '';
        $this->invoiceNotes = '';
        $this->invoiceDate = '';
        $this->dueDate = '';
        $this->serviceFee = 0;

    }
}
