<?php

namespace App\Livewire\Admin\Invoice;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Events\InvoicePaidEvent;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\SmsNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class PayInvoiceComponent extends Component
{
    use WithFileUploads;

    public ?Invoice $invoice;


    public $amount;
    public $paid_at;
    public $payment_method = 'CASH';
    public $reference_number;
    public $recorded_by;
    public $receipt;
    public $payment_status = PaymentStatusEnum::PENDING;

    public $overallBalance;
    public $currentInvoiceBalance;

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'paid_at' => 'required|date',
        'payment_method' => 'required|string',
        'reference_number' => 'nullable|string',
        'receipt' => 'nullable|file|max:4096|mimes:jpeg,png,jpg,pdf',
    ];

    protected $smsService;

    public function boot(SmsNotificationService $notificationService): void
    {
        $this->smsService = $notificationService;

    }

    public function render()
    {
        $paymentMethods = PaymentMethod::pluck('name');
        return view('livewire.admin.invoice.pay-invoice-component', compact('paymentMethods'));
    }

    #[On('payInvoice')]
    public function payInvoice($id): void
    {

        $this->invoice = Invoice::with('tenant')->findOrFail($id);

        $this->overallBalance = setting('currency_symbol').' '.number_format($this->invoice?->tenant?->outstanding_balance??0,2);
        $this->currentInvoiceBalance = setting('currency_symbol').' '.number_format($this->invoice?->balance_due??0,2);


        $this->dispatch('showPayInvoiceModal');
    }

    public function submit()
    {
        logger()->info("Submit() called for tenant #{$this->invoice->id}. Invoice ID ={$this->invoice->id}, amount={$this->amount},status={$this->payment_status->value}");


//        dd($this->invoice);
        $this->validate();

        //if receipt is uploaded,store it in storage
        if ($this->receipt) {
            $receipt = Storage::url(Storage::putFile('public/receipts', $this->receipt));
        } else {
            $receipt = null;
        }
       $paymentt= DB::transaction(function () use ($receipt) {


          $payment=  Payment::create([
                'amount' => $this->amount,
                'paid_at' => $this->paid_at,
                'payment_method' => $this->payment_method,
                'reference_number' => $this->reference_number,
                'tenant_id' => $this->invoice->tenant_id,
                'payment_receipt' => $receipt,
                'invoice_id' => $this->invoice->id,
                'recorded_by' => auth()->id(),
                'landlord_id' => $this->invoice->landlord_id,
                'commission' => $this->invoice->commission,
                'property_id' => $this->invoice->property_id,
                'house_id' => $this->invoice->house_id,
                'status' => $this->payment_status,

            ]);



            //if payment_status is paid,update invoice status to paid
            if ($this->payment_status == PaymentStatusEnum::PAID) {
//                dd('Pay invoice');
                $this->invoice->pay($this->amount);
                InvoicePaidEvent::dispatch($this->invoice);


            }
            return $payment;


        });

        $this->invoice->refresh();

        $tenant = $this->invoice->tenant;

        $payment_data = [
            'tenant_name' => $this->invoice->tenant->name,
            'amount' => setting('currency_symbol').' '.number_format($this->amount,2),
            'receipt_number' => $this->reference_number,
            'balance' => setting('currency_symbol').' '.number_format($tenant->outstanding_balance??0,2),

        ];

        if ($this->payment_status == PaymentStatusEnum::PAID) {
            $this->smsService->sendNotification(
                type: NotificationType::PAYMENT_RECEIVED->value,
                data: $payment_data,
                phoneNumber: $this->invoice->tenant->phone_number);
        }


        $message = 'Payment for invoice #' . $this->invoice->invoice_id . ' recorded successfully!';

        $this->dispatch('printPaymentReceipt', $paymentt->id);

//        return redirect()->route('admin.rent-invoice.index')
//            ->with('success', $message);

    }

}
