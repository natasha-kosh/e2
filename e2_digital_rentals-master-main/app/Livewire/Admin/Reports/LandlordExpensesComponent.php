<?php

namespace App\Livewire\Admin\Reports;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use PDF;
use Symfony\Component\HttpFoundation\StreamedResponse;

//use Barryvdh\DomPDF\Facade\Pdf;

class LandlordExpensesComponent extends Component
{

    public $start_date, $end_date, $landlord_id, $landlord_name;
    public $landlords = [];
    public Collection $expenses;

    protected $rules = [
        'start_date' => 'required',
        'end_date' => 'required',
        'landlord_id' => 'required',
    ];

    public function mount()
    {
        $this->expenses = collect();
        $this->landlords = User::role('landlord')->select('id', 'name')->get();

    }

    #[Computed]
    public function landlordUser(): User|null
    {
        return User::find($this->landlord_id);


    }

    //updatedLandlordId
    public function updatedLandlordId()
    {
        //get the landlord from the collection
        $landlord = $this->landlords->where('id', $this->landlord_id)->first();
        //set the landlord name
        $this->landlord_name = $landlord->name ?? '';


    }

    public function render(): Factory|View|Application
    {
        return view('livewire.admin.reports.landlord-expenses-component');
    }

    public function fetchReport()
    {
        $this->validate();

        $this->expenses = Expense::query()
            ->with('category')
            ->where('landlord_id', $this->landlord_id)
            ->whereBetween('incurred_on', [$this->start_date, $this->end_date])
            ->get();


    }

    #[Computed]
    public function showExportPdf(): bool
    {
        //expenses should not be empty
        return !empty($this->expenses) && $this->landlord_id;

    }

    public function printReport(): StreamedResponse
    {
        $expenses = $this->expenses;
        $start_date = $this->from_date;
        $end_date = $this->to_date;
        $landlord_name = $this->landlord_name;
        $pdf = PDF::loadView('admin.reports.print.landlord_expenses_print',
            compact('expenses', 'start_date', 'end_date', 'landlord_name'));

        return \response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'landlord-expenses.pdf');
    }
}
