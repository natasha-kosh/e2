<?php

namespace App\Livewire\Admin\Reports;

use App\Enums\PaymentStatusEnum;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\WaterPayment;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

class LandlordIncomeComponent extends Component
{
    public $landlord;
    public $month_year;
    public $rentPayments = [];
    public $waterPayments = [];
    public $paymentsSummary = [];
    public $expenses = [];


    public $start_date;
    public $end_date;

    public $landlord_name;

    protected $rules = [
        'landlord' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
    ];

    public function render()
    {
        $landlords = User::role('landlord')->select('id', 'name', 'email')->get();
        return view('livewire.admin.reports.landlord-income-component', compact('landlords'));
    }

    #[Computed]
    public function landlordUser()
    {
        return User::find($this->landlord);

    }

    public function updatedLandlord(): void
    {
        $this->landlord_name = User::find($this->landlord)?->name;
        //clear the payments and expenses
        $this->payments = [];
        $this->expenses = [];
    }

    public function submit()
    {
        $this->validate();

        //get payments for the selected month and year and landlord
        $this->rentPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('landlord_id', $this->landlord)
            ->get();

        $this->waterPayments = WaterPayment::query()
            ->with(['invoice.property', 'invoice.house'])
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->whereHas('invoice.property', function ($q) {
                $q->where('landlord_id', $this->landlord);
            })
            ->get();
        $summary = [];
        foreach ($this->rentPayments as $r) {
            $unit = $r->house->name ?? 'Unknown';
            $commission = $r->commission;
            $property = $r->property->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [     
                    'unit' => $unit,
                    'property' => $property,
                    'commission' => $commission,
                    'landlord_commission' => 0,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['rent'] += $r->amount;
            $summary[$unit]['landlord_commission'] += $r->amount * ($r->commission / 100);

        }
        foreach ($this->waterPayments as $w) {
            $unit = $w->invoice->house->name ?? 'Unknown';
            $property = $w->invoice->property->name ?? 'Unknown';
            if (!isset($summary[$unit])) {
                $summary[$unit] = [
                    'unit' => $unit,
                    'property' => $property,
                    'commission' => 0,
                    'landlord_commission' => 0,
                    'rent' => 0,
                    'water' => 0,
                ];
            }
            $summary[$unit]['water'] += $w->amount;
        }
        $this->paymentsSummary = collect(array_values($summary));
        //dd($this->paymentsSummary);

        //get expenses for the selected month and year and landlord
        $this->expenses = Expense::query()
            ->with('property:id,name', 'house:id,name', 'category')
            ->whereBetween('incurred_on', [$this->start_date, $this->end_date])
            ->where('landlord_id', $this->landlord)
            ->get();


    }

    #[Computed]
    public function shouldExportPdf(): bool
    {
        //either payments or expenses should not be empty
        return !empty($this->paymentsSummary) || !empty($this->expenses);

    }


    public function exportToPDF()
    {

        $this->validate();
//        $data = [
//            'start_date' => $this->start_date,
//            'end_date' => $this->end_date,
//            'landlord'=>$this->landlordUser,
//            'expenses'=>$this->expenses,
//            'payments'=>$this->payments
//        ];
//
//        $pdf = PDF::loadView('admin.reports.pdfs.landlord-report-template', $data);
//
//        $pdf_name = 'landlord-report-'.$this->landlordUser?->name.'.pdf';
//
//        try {
//            return $pdf->stream($pdf_name);
//        } catch (MpdfException $e) {
//            return $e->getMessage();
//        }

        // Redirect to the PDF route with parameters
        return redirect()->route('admin.reports.landlord_income.pdf', [
            'startDate' => $this->start_date,
            'endDate' => $this->end_date,
            'landlordId' => $this->landlordUser->id
        ]);


    }
}
