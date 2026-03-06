<?php

namespace App\Livewire\Admin\Reports;

use App\Enums\PaymentStatusEnum;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class TenantPaymentsComponent extends Component
{
    public $start_date, $end_date, $tenant_id;
    public array $tenants = [];

    public $approvedPayments = [];
    public $pendingPayments = [];
    public $cancelledPayments = [];

    public function mount(): void
    {
        $this->tenants = User::role('tenant')->select(['id', 'name', 'email'])
            ->get()
            ->map(function ($landlord) {
                return [
                    'text' => $landlord->name,
                    'value' => $landlord->id
                ];
            })->toArray();
    }

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.reports.tenant-payments-component');
    }

    #[Computed]
    public function tenantUser(): User|null
    {
        return User::find($this->tenant_id);

    }

    #[Computed]
    public function shouldExportPdf(): bool
    {
        return $this->start_date && $this->end_date && $this->tenant_id;

    }

    public function submit()
    {
        $this->validate([
            'start_date' => 'required',
            'end_date' => 'required',
            'tenant_id' => 'required'
        ]);

        $this->approvedPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::PAID)
            ->where('tenant_id', $this->tenant_id)
            ->get();

        $this->pendingPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::PENDING)
            ->where('tenant_id', $this->tenant_id)
            ->get();

        $this->cancelledPayments = Payment::query()
            ->with('property:id,name', 'house:id,name')
            ->whereBetween('paid_at', [$this->start_date, $this->end_date])
            ->where('status', PaymentStatusEnum::CANCELLED)
            ->where('tenant_id', $this->tenant_id)
            ->get();

    }
}
