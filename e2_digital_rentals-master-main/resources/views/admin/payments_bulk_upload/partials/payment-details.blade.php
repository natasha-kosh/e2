<form action="{{ route('admin.payments-bulk-upload.match', $payment) }}" method="POST" id="matchForm">
    @csrf
    <div class="payment-details-card">
        <h4>Payment Details</h4>
        <div class="details-grid">
            <div class="detail-item">
                <strong>Total Amount:</strong> 
                {{ setting('currency_symbol') }} {{ number_format($payment->amount, 2) }}
            </div>
            <div class="detail-item">
                <strong>Applied Amount:</strong> 
                {{ setting('currency_symbol') }} {{ number_format($payment->applied_amount, 2) }}
            </div>
            <div class="detail-item">
                <strong>Remaining Amount:</strong> 
                <span id="remainingAmount">{{ setting('currency_symbol') }} {{ number_format($payment->remainingAmount(), 2) }}</span>
            </div>
            <div class="detail-item">
                <strong>Payment Date:</strong> 
                {{ $payment->payment_date->format('d M, Y') }}
            </div>
        </div>
    </div>

    <h5 class="mt-4">Pending Invoices for House: {{ $payment->house_no }}</h5>

    @if($invoices->isEmpty())
        <div class="alert alert-info">
            No pending invoices found for this house.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="50">Select</th>
                        <th>Type</th>
                        <th>Invoice</th>
                        <th>Tenant</th>
                        <th>Invoice Date</th>
                        <th>Total Amount</th>
                        <th>Amount Paid</th>
                        <th>Balance Due</th>
                        <th>Status</th>
                        <th width="150">Amount to Apply</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                    <tr>
                        <td>
                            <input type="checkbox" 
                                   name="invoice_ids[]" 
                                   value="{{ $invoice->id }}" 
                                   class="invoice-checkbox"
                                   data-balance="{{ $invoice->balance_due }}"
                                   data-type="{{ $invoice->invoice_type }}">
                            <input type="hidden" 
                                   name="invoice_types[]" 
                                   value="{{ $invoice->invoice_type }}"
                                   class="invoice-type-{{ $invoice->id }}">
                        </td>
                        <td>
                            <span class="badge badge-{{ $invoice->invoice_type === 'rent' ? 'primary' : 'info' }}">
                                {{ ucfirst($invoice->invoice_type) }}
                            </span>
                        </td>
                        <td>
                            @if($invoice->invoice_type === 'rent')
                                {{ $invoice->invoice_id }}
                            @else
                                WTR-{{ $invoice->id }}
                            @endif
                        </td>
                        <td>{{ $invoice->tenant?->name ?? '-' }}</td>
                        <td>{{ $invoice->invoice_date->format('d M, Y') }}</td>
                        <td>{{ setting('currency_symbol') }} {{ number_format($invoice->amount, 2) }}</td>
                        <td>{{ setting('currency_symbol') }} {{ number_format($invoice->amount_paid, 2) }}</td>
                        <td>{{ setting('currency_symbol') }} {{ number_format($invoice->balance_due, 2) }}</td>
                        <td>
                            <span class="badge badge-{{ $invoice->status->value === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($invoice->status->value) }}
                            </span>
                        </td>
                        <td>
                            <input type="number" 
                                   name="amounts[]" 
                                   class="form-control amount-input" 
                                   step="0.01" 
                                   min="0" 
                                   max="{{ $invoice->balance_due }}"
                                   value="0"
                                   data-invoice-id="{{ $invoice->id }}"
                                   disabled
                                   >
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <!-- <tr>
                        <td colspan="9" class="text-right"><strong>Total to Apply:</strong></td>
                        <td>
                            <strong id="totalToApply">{{ setting('currency_symbol') }} 0.00</strong>
                        </td>
                    </tr> -->
                </tfoot>
            </table>
        </div>

        <div class="alert alert-danger d-none" id="amountWarning">
            Total amount to apply exceeds remaining payment amount!
        </div>
    @endif
</form>


<style>
.payment-details-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.detail-item {
    padding: 10px;
    background: white;
    border-radius: 4px;
}

.form-actions {
    display: flex;
    gap: 10px;
}

.badge {
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
}

.badge-primary {
    background-color: #007bff;
    color: white;
}

.badge-info {
    background-color: #17a2b8;
    color: white;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}
</style>