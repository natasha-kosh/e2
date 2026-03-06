<?php

namespace App\Livewire\Admin\Invoice;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Models\Payment;
use App\Services\SmsNotificationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class DeletePaymentComponent extends Component
{
    public ?Payment $payment = null;

    protected $smsService;

    public function mount(SmsNotificationService $smsService): void
    {
        $this->smsService = $smsService;
    }

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.invoice.delete-payment-component');
    }

    #[On('deletePayment')]
    public function deletePayment($id): void
    {
        $this->payment = Payment::findOrFail($id);
        $this->dispatch('openDeletePaymentModal');
    }

    public function resetAll(): void
    {
        $this->payment = null;
    }

    public function submit(): void
    {
        $amount = 0.0;
        DB::transaction(function () use (&$amount) {
            //check if the payment has been paid
            if ($this->payment->status == PaymentStatusEnum::PAID) {
                $amount = $this->payment->amount;
                $this->payment->invoice->pay(amount: -$amount);

            }

            $this->payment->delete();

            $this->payment->invoice->updateStatus();
        });

        $this->dispatch('refreshTable');
        $this->sendPaymentCancellationNotification($this->payment->invoice, $amount, 'rent');

    }


    /**
     * Send payment cancellation notification to tenant
     */
    protected function sendPaymentCancellationNotification($invoice, float $amount, string $type)
    {
        try {
            $tenant = $invoice->tenant;
            $tenant->refresh();

            $invoiceId = $invoice->invoice_id;

            $paymentData = [
                'tenant_name' => $tenant->name,
                'amount' => setting('currency_symbol') . ' ' . number_format($amount, 2),
                'receipt_number' => $invoiceId,
                'balance' => setting('currency_symbol') . ' ' . number_format($tenant->outstanding_balance ?? 0, 2),
                'type' => $type,
            ];
            app(SmsNotificationService::class)->sendNotification(
                type: NotificationType::PAYMENT_CANCELLATION->value,
                data: $paymentData,
                phoneNumber: $tenant->phone_number
            );

        } catch (\Exception $e) {
            Log::warning('SMS notification failed for ' . $type . ' invoice ' . $invoice->id . ': ' . $e->getMessage());
        }
    }
}
