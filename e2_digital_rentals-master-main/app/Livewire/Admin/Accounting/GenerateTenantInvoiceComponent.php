<?php

namespace App\Livewire\Admin\Accounting;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Models\Invoice;
use App\Models\Lease;
use App\Services\InvoiceGenerationService;
use App\Services\SmsNotificationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;

class GenerateTenantInvoiceComponent extends Component
{
    use LivewireAlert;

    public ?Lease $lease = null;
    public $nextInvoiceDate = null;
    public $formattedNextInvoiceDate = null;

    protected $smsService;
    protected InvoiceGenerationService $invoiceGenerationService;

    public function boot(SmsNotificationService $notificationService,InvoiceGenerationService $invoiceGenerationService): void
    {
        $this->smsService = $notificationService;
        $this->invoiceGenerationService = $invoiceGenerationService;
    }

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.accounting.generate-tenant-invoice-component');
    }

    #[On('generateInvoice')]
    public function showModal($id): void
    {
        $this->nextInvoiceDate = null;
        $this->lease = Lease::with(['tenant:id,name,email,phone,country_code', 'property:id,name', 'house:id,name', 'latestInvoice', 'tenant.overpayment','bills'])
            ->findOrFail($id);

        $this->calculateNextInvoiceDate();

        //if lease does not have an invoice, set next invoice date to lease start date
//        if (!$this->lease->latestInvoice) {
//            $this->nextInvoiceDate = now()->toDateString();
//
//            $this->formattedNextInvoiceDate = Date::parse($this->nextInvoiceDate)->format('F Y');
//        } else {
//            $last_invoice_date = $this->lease->latestInvoice->invoice_date;
//            $lease_cycle_in_months = $this->lease->rent_cycle;
//            $this->nextInvoiceDate = $last_invoice_date->copy()
//                ->addMonthsNoOverflow($lease_cycle_in_months)
//                ->startOfMonth();
//
//            $this->formattedNextInvoiceDate = Date::parse($this->nextInvoiceDate)->format('F Y');
//
//        }


        $this->dispatch('showTenantInvoiceModal');

    }

    private function calculateNextInvoiceDate(): void
    {
        $leaseCycleInMonths = $this->lease->rent_cycle;

        if ($this->lease->last_invoice_date) {
            $this->nextInvoiceDate = $this->lease->last_invoice_date->copy()
                ->addMonthsNoOverflow($leaseCycleInMonths)
                ->setDay($this->lease->invoice_generation_day)
                ->toDateString();
        } else {

            $this->nextInvoiceDate= Carbon::parse($this->lease->start_date)
                ->addMonthsNoOverflow($leaseCycleInMonths)
                ->setDay($this->lease->invoice_generation_day)
                ->toDateString();
        }

        $this->formattedNextInvoiceDate = Carbon::parse($this->nextInvoiceDate)->format('F Y');
    }

    public function createInvoice(): void
    {
        try {
            DB::beginTransaction();

            // Generate single invoice using the service
            $invoice = $this->invoiceGenerationService->generateSingleInvoice(
                $this->lease,
                Carbon::parse($this->nextInvoiceDate)
            );

            // Send SMS notification
            $this->sendInvoiceNotification($invoice);

            DB::commit();

            $this->handleSuccess(invoiceId: $invoice->invoice_id);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->handleError($e);
        }
    }


//    public function createInvoice()
//    {
//        $invoice= DB::transaction(function () {
//            $currentDate = now();
//
//            $lease = $this->lease;
//
//            $invoice = Invoice::create([
//                'amount' => $lease->rent,
//                'bills_amount' => $lease->bills->sum('amount'),
//                'tenant_id' => $lease->tenant_id,
//                'property_id' => $lease->property_id,
//                'house_id' => $lease->house_id,
//                'lease_reference' => $lease->lease_id,
//                'status' => PaymentStatusEnum::PENDING->value,
//                'bills' => $lease->bills->map(function ($bill) {
//                    return [
//                        'name' => $bill->name,
//                        'amount' => $bill->amount,
//                    ];
//                }),
//                'invoice_date' => $this->nextInvoiceDate,
//                'lease_id' => $lease->id,
//                'invoice_notes' => $lease->invoice_notes,
//            ]);
//
//            //total amount to be paid
//            $totalAmount = $invoice->amount + $invoice->bills_amount;
//            //check tenant overpayment,else default to 0
//            $overpayment = $lease->tenant->overpayment ? $lease->tenant->overpayment->amount : 0;
//            if ($overpayment > 0) {
//                //check if overpayment is greater than invoice total
//                if ($overpayment >= $totalAmount) {
//                    $invoice->update([
//                        'paid_amount' => $totalAmount,
//                        'status' => PaymentStatusEnum::PAID->value,
//                    ]);
//                    $lease->tenant->overpayment->update([
//                        'amount' => $overpayment - $totalAmount,
//                    ]);
//                } else {
//                    $invoice->update([
//                        'paid_amount' => $overpayment,
//                        'status' => PaymentStatusEnum::PARTIALLY_PAID->value,
//                    ]);
//                    $lease->tenant->overpayment->update([
//                        'amount' => 0,
//                    ]);
//                }
//            }
//
//            return $invoice;
//        });
//
//        $data = [
//            'tenant_name' => $this->lease->tenant->name,
//            'invoice_number' => $invoice->invoice_id,
//            'amount' => setting('currency_symbol') . ' ' . number_format($invoice->amount, 2),
//            'service_period' => $invoice->invoice_date->format('F Y'),
//            'due_date' => $invoice->invoice_date->addDays(5)->toDateString(),
//        ];
//
//
//        $this->smsService->sendNotification(
//            type: NotificationType::INVOICE_GENERATED->value,
//            data: $data,
//            phoneNumber: $invoice->tenant?->phone_number);
//
//        $this->dispatch('closeTenantInvoiceModal');
//
//        $this->alert('success','Manual invoice created successfully');
//
//        $this->lease = null;
//
//
//    }

    private function sendInvoiceNotification($invoice): void
    {
        $data = [
            'tenant_name' => $this->lease->tenant->name,
            'invoice_number' => $invoice->invoice_id,
            'amount' => setting('currency_symbol') . ' ' . number_format($invoice->amount, 2),
            'service_period' => $invoice->invoice_date->format('F Y'),
            'due_date' => $invoice->invoice_date->addDays(5)->toDateString(),
        ];

        try {
            $this->smsService->sendNotification(
                type: NotificationType::INVOICE_GENERATED->value,
                data: $data,
                phoneNumber: $invoice->tenant?->phone_number
            );
        }catch (\Exception $e) {
            Log::error('SMS sending failed invoice generated notification: ' . $e->getMessage());
        }
    }

    private function handleSuccess(string $invoiceId): void
    {
        $this->dispatch('closeTenantInvoiceModal');
        $this->dispatch('refreshTable');  // Add this if you need to refresh a table/list
        $this->alert('success','Manual invoice created with id: ' . $invoiceId);
        $this->reset(['lease', 'nextInvoiceDate', 'formattedNextInvoiceDate']);
    }

    private function handleError(\Exception $e): void
    {
        $this->alert('error',$e->getMessage());


    }
}
