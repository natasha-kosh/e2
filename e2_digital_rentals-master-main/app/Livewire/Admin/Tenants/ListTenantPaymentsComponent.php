<?php

namespace App\Livewire\Admin\Tenants;

use App\Models\Payment;
use App\Models\WaterPayment;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class ListTenantPaymentsComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $totalPayments;

    #[Locked]
    public ?string $tenant_id = null;

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.admin.tenants.list-tenant-payments-component');
    }

    public function mount($tenant_id)
    {
        $rentPayments = Payment::query()
        ->where('tenant_id', $this->tenant_id)
        ->select([
            'id',
            'amount',
            'paid_at',
            'payment_method',
            'reference_number',
            'status',
            DB::raw("'rent' as payment_type"),
        ]);

    $waterPayments = WaterPayment::query()
        ->where('tenant_id', $this->tenant_id)
        ->select([
            'id',
            'amount',
            'paid_at',
            'payment_method',
            'reference_number',
            DB::raw("'paid' as status"),
            DB::raw("'water' as payment_type"),
        ]);
        $allPayments =  $rentPayments->unionAll($waterPayments);
        $this->totalPayments = $allPayments->sum('amount');

    }
    #[Computed]
    public function payments(): \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Pagination\LengthAwarePaginator|array
    {
        $rentPayments = Payment::query()
        ->where('tenant_id', $this->tenant_id)
        ->select([
            'id',
            'amount',
            'paid_at',
            'payment_method',
            'reference_number',
            'status',
            DB::raw("'rent' as payment_type"),
        ]);

    $waterPayments = WaterPayment::query()
        ->where('tenant_id', $this->tenant_id)
        ->select([
            'id',
            'amount',
            'paid_at',
            'payment_method',
            'reference_number',
            DB::raw("'paid' as status"),
            DB::raw("'water' as payment_type"),
        ]);
    
    return $rentPayments
        ->unionAll($waterPayments)
        ->orderBy('paid_at', 'desc')
        ->paginate(20, pageName: 'payments-page');

    }
    #[Computed]
    public function waterPayments(): int
    {
        return WaterPayment::where('tenant_id', $this->tenant_id)
        ->sum('amount');
    }
    #[Computed]
    public function rentPayments(): int
    {
        return Payment::where('tenant_id', $this->tenant_id)
        ->sum('amount');
    }
    
}
