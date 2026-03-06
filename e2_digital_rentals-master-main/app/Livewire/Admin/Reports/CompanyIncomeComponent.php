<?php

namespace App\Livewire\Admin\Reports;

use App\Enums\PaymentStatusEnum;
use App\Models\Expense;
use App\Models\Payment;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CompanyIncomeComponent extends Component
{

    public $month_year;
    public $payments = [];
    public $expenses = [];

    public $start_date;
    public $end_date;

    protected $rules = [
        'start_date' => 'required',
        'end_date' => 'required',
    ];


    public function render()
    {
        return view('livewire.admin.reports.company-income-component');
    }

    public function submit()
    {
        $this->validate();


        //get payments for the selected month and year and landlord
        $this->payments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::PAID)
            ->get();

        //get expenses for the selected month and year and landlord
        // $this->expenses = Expense::query()
        //     ->with('property:id,name', 'house:id,name', 'category')
        //     ->whereBetween('incurred_on', [$this->start_date, $this->end_date])
        //     ->whereNull('landlord_id')
        //     ->get();

    }

    #[Computed]
    public function shouldExportPdf(): bool
    {
        //either payments or expenses are not empty
        return count($this->payments) > 0 || count($this->expenses) > 0;


    }
}
