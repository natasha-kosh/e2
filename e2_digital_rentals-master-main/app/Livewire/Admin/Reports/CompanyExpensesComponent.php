<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Expense;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use PDF;
use Symfony\Component\HttpFoundation\StreamedResponse;

//use Barryvdh\DomPDF\Facade\Pdf;

class CompanyExpensesComponent extends Component
{

    public $start_date;
    public $end_date;

    public Collection $expenses;

    protected $rules = [
        'start_date' => 'required',
        'end_date' => 'required',
    ];

    public function mount()
    {
        $this->expenses = collect();
    }

    public function render()
    {
        return view('livewire.admin.reports.company-expenses-component');
    }

    public function fetchExpenses()
    {
//        $this->validate();

        //Get all expenses with related category where landlord_id is null and incurred_on is between from_date and end_date.Group by category so that data can be displayed in blade, and sum the amount of each category.
        $this->expenses = Expense::query()
            ->with('category')
            ->whereNull('landlord_id')
            ->whereBetween('incurred_on', [$this->start_date, $this->end_date])
            ->get();


    }

    #[Computed]
    public function shouldExportPdf(): bool
    {
        return !empty($this->start_date) && !empty($this->end_date);

    }

    public function printReport(): StreamedResponse
    {
        $expenses = $this->expenses;
        $start_date = $this->from_date;
        $end_date = $this->to_date;
        $pdf = PDF::loadView('admin.reports.print.company-expenses_print', compact('expenses', 'start_date', 'end_date'));

        return \response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'company-expenses.pdf');
    }


}
