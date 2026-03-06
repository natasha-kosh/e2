<div class="modal fade" id="{{ $id ?? 'matchPaymentModal' }}" tabindex="-1" aria-labelledby="{{ $labelId ?? 'matchPaymentModalLabel' }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="{{ $labelId ?? 'matchPaymentModalLabel' }}">
                    {{ $title ?? 'Match Payment to Invoices' }}
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Dynamic payment details will be injected here -->
                <div id="{{ $contentId ?? 'modalPaymentContent' }}">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading payment details...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                <!-- TODO: See if we can autofill amounts -->
                <!-- <button type="button" class="btn btn-info" onclick="window.autoFillPayments()">
                    <i class="fas fa-magic"></i> Auto-fill Amounts
                </button> -->
                <button type="button" class="btn btn-primary" id="{{ $btnId ?? 'matchPaymentBtn' }}">
                    <i class="fas fa-check"></i> {{ $buttonText ?? 'Apply Payments' }}
                </button>
            </div>
        </div>
    </div>
</div>
