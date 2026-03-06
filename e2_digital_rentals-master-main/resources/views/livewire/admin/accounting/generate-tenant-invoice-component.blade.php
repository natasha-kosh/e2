<div class="modal fade" id="tenantInvoiceModal" tabindex="-1" aria-labelledby="tenantInvoiceModalLabel" wire:ignore.self
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tenantInvoiceModalLabel">Generate Tenant Invoice Manually.</h5>
            </div>
            <div class="modal-body">
                <div>
                    <h4 class="mb-3">Tenant Details</h4>
                    <p class="mb-1">Name: {{ $lease?->tenant?->name }}</p>
                    <p class="mb-1">Email: {{ $lease?->tenant?->email }}</p>
                </div>
                <hr class="my-4">
                <div>
                    <h4 class="mb-3">Property Details</h4>
                    <p class="mb-1">Property: {{ $lease?->property?->name }}</p>
                    @if($lease?->house)
                        <p class="mb-0">House: {{ $lease?->house?->name }}</p>
                    @endif
                </div>
                @if($lease?->last_invoice_date)
                    <hr class="my-4">
                    <div>
                        <h4 class="mb-3">Last Invoice</h4>
                        <p class="mb-0">Created: {{ $lease->last_invoice_date->format('F Y') }}</p>
                    </div>

                @endif
                <hr class="my-4">
                <div>
                    <h4 class="mb-3">New Invoice</h4>
                    <p class="mb-0">For: {{ $formattedNextInvoiceDate }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <x-button wire:click="createInvoice" loading="{{__('Generating ...')}}" class="btn btn-primary">
                    Generate
                </x-button>
            </div>
        </div>
    </div>
</div>

@assets
<style>
    .modal-content {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .modal-header {
        background-color: #f8f9fa;
        border-bottom: none;
        padding: 1.5rem;
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: none;
        padding: 1rem 1.5rem;
        justify-content: flex-end;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004a9b;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #56595d;
        border-color: #50555a;
    }
</style>
@endassets

@script
<script>
    $wire.on('showTenantInvoiceModal', () => {
        $('#tenantInvoiceModal').modal('show');
    })

    $wire.on('closeTenantInvoiceModal', () => {
        $('#tenantInvoiceModal').modal('hide');
    })
</script>
@endscript
