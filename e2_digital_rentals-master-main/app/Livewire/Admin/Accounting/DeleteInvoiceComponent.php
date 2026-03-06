<?php

namespace App\Livewire\Admin\Accounting;

use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Component;

class DeleteInvoiceComponent extends Component
{
    use LivewireAlert;
    public $invoice;

    public function render()
    {
        return view('livewire.admin.accounting.delete-invoice-component');
    }

    #[On('delete-invoice')]
    public function deleteInvoice($id): void
    {
        $this->invoice = Invoice::with(['payments','lease'])->findOrFail($id);

        $this->dispatch('showDeletionModal');

    }

    public function submit(): void
    {
       DB::beginTransaction();

        try {
            $lease=$this->invoice->lease;
            $this->invoice->payments()->delete();
            $this->invoice->delete();

            if (!$lease) {
                return;
            }

            if ($lease) {
                // guard against null dates before calling isSameMonth()
                $lastDate = $lease->last_invoice_date;
                $invoiceDate = $this->invoice?->invoice_date;

                if ($lastDate && $invoiceDate && $lastDate->isSameMonth($invoiceDate)) {
                    $lease->update(['last_invoice_date' => null]);
                }

                // refresh the lease and update last_invoice_date from latest invoice (may be null)
                $lease->refresh();
                $lease->update(['last_invoice_date' => $lease->latestInvoice?->invoice_date]);
            }

            DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();

            $this->alert('error', $e->getMessage());
        }


        $this->dispatch('refreshTable');

        $this->alert('success', 'Invoice deleted successfully');

    }

    public function resetAll(): void
    {
        $this->invoice = null;
    }
}
