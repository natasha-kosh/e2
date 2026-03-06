<?php

namespace App\Livewire\Admin\Reports;

use App\Enums\PaymentStatusEnum;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Models\WaterPayment;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PropertyIncomeComponent extends Component
{
    public $property;
    public $month_year;
    public $payments = [];
    public $expenses = [];
    public $rentPayments = [];
    public $waterPayments = [];
    public $paymentsSummary = [];
    public $totalRent;
    public $totalWater;
    public $totalAmount;

    public $start_date;
    public $end_date;

    protected $rules = [
        'property' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
    ];

    #[Computed]
    public function selectedProperty(): Property|null
    {
        return Property::find($this->property);

    }


    public function render()
    {
        $properties = Property::select('id', 'name')->get();
        return view('livewire.admin.reports.property-income-component', compact('properties'));
    }


    public function submit()
    {
        $this->validate();


        //get payments for the selected month and year and landlord
        $this->rentPayments = Payment::query()
            ->with('house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('property_id', $this->property)
            ->get();

        $this->waterPayments = WaterPayment::query()
            ->with(['invoice.house:id,name'])
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->whereHas('invoice', function ($q) {
                $q->where('property_id', $this->property);
            })
            ->get();

        $summary = [];
        foreach ($this->rentPayments as $r) {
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

        foreach ($this->waterPayments as $w) {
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
        
        $this->paymentsSummary = collect($summary)
            ->map(function ($item) {
            return [
                'unit'  => $item['unit'] ?? '',
                'rent'  => (float) ($item['rent'] ?? 0),
                'water' => (float) ($item['water'] ?? 0),
            ];
        })
        ->values();
        $this->totalRent = $this->paymentsSummary->sum('rent');
        $this->totalWater = $this->paymentsSummary->sum('water');
        $this->totalAmount = $this->totalRent + $this->totalWater;
        //get expenses for the selected month and year and landlord
        $this->expenses = Expense::query()
            ->with('house:id,name', 'category')
            ->whereBetween('incurred_on', [$this->start_date, $this->end_date])
            ->where('property_id', $this->property)
            ->get();

    }

    #[Computed]
    public function shouldExportPDF(): bool
    {
        //either payments or expenses should not be empty
        return !empty($this->paymentsSummary) || !empty($this->expenses);

    }
}
