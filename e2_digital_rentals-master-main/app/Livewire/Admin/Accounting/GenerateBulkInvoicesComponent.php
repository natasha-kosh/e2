<?php

namespace App\Livewire\Admin\Accounting;

use App\Services\InvoiceGenerationService;
use Livewire\Component;
use Symfony\Component\Console\Command\Command as CommandAlias;

class GenerateBulkInvoicesComponent extends Component
{

    public $date;

    private InvoiceGenerationService $invoiceGenerationService;

    public function boot(InvoiceGenerationService $service): void
    {
        $this->invoiceGenerationService = $service;
    }


    public function render()
    {
        return view('livewire.admin.accounting.generate-bulk-invoices-component');
    }

    public function generateInvoices(): void
    {
        $this->validate([
            'date' => 'required|date'
        ]);

        try {
            $generatedInvoices = $this->invoiceGenerationService->generateInvoices($this->date);
            session()->flash('success', "Successfully generated {$generatedInvoices->count()} invoices");
        } catch (\Exception $e) {
            session()->flash('error', "Failed to generate invoices: {$e->getMessage()}");
        }

    }
}
