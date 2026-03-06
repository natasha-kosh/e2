<?php

namespace App\Livewire\Admin\Tenants;

use App\Models\WaterBillInvoice;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ListTenantWaterInvoicesComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $totalInvoices;

    #[Locked]
    public ?string $tenant_id = null;


    public function render(): \Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.admin.tenants.list-tenant-water-invoices-component');
    }
    public function mount($tenant_id)
    {
        $this->totalInvoices = WaterBillInvoice::where('tenant_id', $this->tenant_id)->sum('amount');
    }
    #[Computed]
    public function invoices(): \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Pagination\LengthAwarePaginator|array
    {
        return WaterBillInvoice::query()
            ->with(['property:id,name', 'house:id,name'])
            ->where('tenant_id', $this->tenant_id)
            ->latest('created_at')
            ->paginate(20, pageName: 'invoices-page');

    }
    #[Computed]
    public function pendingInvoices(): int
    {
        $pendingInvoices = WaterBillInvoice::where('tenant_id', $this->tenant_id)
        ->where('status', 'pending')
        ->get();
        return $pendingInvoices->sum('balance_due');
    }

    #[Computed]
    public function partiallyPaidInvoices(): int
    {
        $partialInvoices = WaterBillInvoice::where('tenant_id', $this->tenant_id)
            ->where('status','partially_paid')
            ->get();
        return $partialInvoices->sum('balance_due');
    }

}
