<?php

namespace App\Livewire\Admin\Lease;

use App\Enums\NotificationType;
use App\Models\Deposit;
use App\Notifications\DepositRefundedNotification;
use App\Services\SmsNotificationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class RefundDepositComponent extends Component
{
    use LivewireAlert, WithFileUploads;

    public $depositId;

    public $amount, $refund_date, $refund_receipt;

    protected $rules = [
        'amount' => 'required|numeric',
        'refund_date' => 'required|date',
        'refund_receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:12048',

    ];

    protected $smsService;

    public function boot(SmsNotificationService $notificationService): void
    {
        $this->smsService = $notificationService;

    }


    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.lease.refund-deposit-component');
    }

    #[On('refundDeposit')]
    public function refundDeposit($id): void
    {
        $this->depositId = $id;
        $this->dispatch('showRefundModal');
    }


    public function submit(): void
    {
        $this->validate();


        $deposit = Deposit::with('tenant')->findOrFail($this->depositId);

        if ($this->refund_receipt) {
            $receipt = Storage::url(Storage::putFile('public/documents', $this->refund_receipt));
        } else {
            $receipt = null;
        }

        $deposit->update([
            'refund_amount' => $this->amount,
            'refund_date' => $this->refund_date,
            'refund_receipt' => $receipt,
            'refund_paid' => 1,
        ]);

        //refresh deposit with relationships
        $deposit->refresh();

        $details = [
            'date' => $this->refund_date,
            'amount' => setting('currency_symbol') . ' ' . number_format($this->amount,2),
            'tenant_name' => $deposit?->tenant?->name??'Archived Tenant',
//            'property' => $deposit->lease->house->property->name,
//            'house' => $deposit->lease->house->name

        ];

        $user=$deposit->tenant;

        if ($user){
            $user->notify(new DepositRefundedNotification($details));

            $this->smsService->sendNotification(
                type: NotificationType::DEPOSIT_REFUND->value,
                data: $details,
                phoneNumber: $deposit->tenant?->phone_number);


        }



        $this->alert('success', __('Deposit Refunded Successfully'));

        $this->reset(['amount', 'refund_date', 'refund_receipt', 'depositId']);

        $this->dispatch('refreshTable');

    }
}
