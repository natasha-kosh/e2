@extends('layouts.main')

@section('content')
    <div class="nk-content">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4>Upload: {{ $upload->original_filename }}</h4>
                        <div>
                            <span class="badge bg-info">Total: {{ $upload->payments()->count() }}</span>
                            <span class="badge bg-success">Applied: {{ $upload->payments()->where('status', 'fully_applied')->count() }}</span>
                            <span class="badge bg-warning">Pending: {{ $upload->payments()->whereIn('status', ['pending', 'partially_applied'])->count() }}</span>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <div class="nk-block mb-3 mt-4">
                                <a href="{{ route('admin.payments-bulk-upload.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Uploads
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            
                                            <th>Payment Date</th>
                                            <th>Amount</th>
                                            <th>Applied</th>
                                            <th>Remaining</th>
                                            <th>Payment Method</th>
                                            <th>Status</th>
                                            <th>House</th>
                                            <th>Reference</th>
                                            <th>Notes</th>
                                            <th>Actions</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($payments as $payment)
                                            <tr>
                                               
                                                <td>{{ $payment->payment_date->format('d M, Y') }}</td>
                                                <td>{{ setting('currency_symbol') }} {{ number_format($payment->amount, 2) }}</td>
                                                <td>{{ setting('currency_symbol') }} {{ number_format($payment->applied_amount, 2) }}</td>
                                                <td>
                                                    <strong>{{ setting('currency_symbol') }} {{ number_format($payment->remainingAmount(), 2) }}</strong>
                                                </td>
                                                <td>{{ $payment->payment_method }}</td>
                                                 <td>
                                                    @if($payment->status === 'fully_applied')
                                                        <span class="badge bg-success">Fully Applied</span>
                                                    @elseif($payment->status === 'partially_applied')
                                                        <span class="badge bg-warning">Partially Applied</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $payment->house_no }}</td>
                                                <td>{{ $payment->transaction_reference }}</td>
                                                <td>{{ $payment->notes }}</td>
                                                <td>
                                                    @if(!$payment->isFullyApplied())
                                                        <button class="btn btn-sm btn-primary match-invoice-btn"
                                                            data-payment-id="{{ $payment->id }}" 
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#matchPaymentModal">
                                                            <i class="fas fa-link"></i> Match
                                                        </button>
                                                    @else
                                                        <button class="btn btn-sm btn-success" disabled>
                                                            <i class="fas fa-check"></i> Applied
                                                        </button>
                                                    @endif
<!--                                                     
                                                    @if($payment->invoices()->count() > 0)
                                                        <button class="btn btn-sm btn-info view-applied-btn"
                                                            data-payment-id="{{ $payment->id }}">
                                                            <i class="fas fa-eye"></i> View
                                                        </button>
                                                    @endif -->
                                                </td>
                                                <td class="text-end">
                                                    @if(in_array($payment->status, ['fully_applied', 'partially_applied']) || $payment->status === 'pending')
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-icon btn-ghost" type="button" id="opts{{ $payment->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <span class="fs-4">⋯</span>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="opts{{ $payment->id }}">
                                                                @if(in_array($payment->status, ['fully_applied', 'partially_applied']))
                                                                    <li>
                                                                        <button class="dropdown-item py-2 d-flex align-items-center text-warning unmatch-payment-btn" data-payment-id="{{ $payment->id }}">
                                                                            <i class="ni ni-undo me-2"></i> Revert
                                                                        </button>
                                                                    </li>
                                                                @endif

                                                                @if($payment->status === 'pending')
                                                                    <li>
                                                                        <button class="dropdown-item py-2 d-flex align-items-center text-danger delete-payment-btn" data-payment-id="{{ $payment->id }}">
                                                                            <i class="ni ni-trash-fill me-2"></i> Delete
                                                                        </button>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </td>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center">No payments found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<x-match-payment-modal />

@push('scripts')
    <!-- Modal injected content handlers -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalContent = document.getElementById('modalPaymentContent');
            const matchBtn = document.getElementById('matchPaymentBtn');

            // Handle Match Invoice button clicks
            document.querySelectorAll('.match-invoice-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const paymentId = this.dataset.paymentId;

                    // Reset modal
                    modalContent.innerHTML = `
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading payment details...</p>
                        </div>
                    `;

                    // Fetch payment details
                    fetch(`/admin/payments/${paymentId}/details`)
                        .then(res => {
                            if (!res.ok) throw new Error('Failed to load');
                            return res.text();
                        })
                        .then(html => {
                            modalContent.innerHTML = html;
                        })
                        .catch(err => {
                            modalContent.innerHTML = `
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle"></i>
                                    Failed to load payment details. Please try again.
                                </div>
                            `;
                            console.error(err);
                        });
                });
            });

            // Handle Apply Payments button in modal
            matchBtn.addEventListener('click', function () {
                const form = document.getElementById('matchForm');
                
                if (!form) {
                    alert('Form not found. Please refresh and try again.');
                    return;
                }

                // Check if any invoices are selected
                const selectedInvoices = form.querySelectorAll('.invoice-checkbox:checked');
                if (selectedInvoices.length === 0) {
                    alert('Please select at least one invoice.');
                    return;
                }

                // Validate total amount doesn't exceed remaining
                const amountWarning = document.getElementById('amountWarning');
                if (amountWarning && !amountWarning.classList.contains('d-none')) {
                    alert('Total amount to apply exceeds remaining payment amount!');
                    return;
                }

                // Calculate total to apply
                let total = 0;
                form.querySelectorAll('.amount-input:not(:disabled)').forEach(input => {
                    total += parseFloat(input.value) || 0;
                });

                if (total === 0) {
                    alert('Please enter amounts to apply.');
                    return;
                }

                // Confirm before submitting
                if (confirm(`Apply ${total.toFixed(2)} to ${selectedInvoices.length} invoice(s)?`)) {
                    form.submit();
                }
            });
        });
    </script>

    <script>
        // Unmatch / Delete handlers for the three-dots menu
        document.addEventListener('click', function (e) {
            // Unmatch
            if (e.target.closest('.unmatch-payment-btn')) {
                const btn = e.target.closest('.unmatch-payment-btn');
                const id = btn.dataset.paymentId;
                if (!confirm('Unmatch payment?')) return;
                fetch(`/admin/bulk-payments/${id}/unmatch`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                }).then(r => {
                    if (!r.ok) throw r;
                    return r.json();
                }).then(() => location.reload())
                  .catch(() => alert('Failed to unmatch. Please try again.'));
            }

            // Delete
            if (e.target.closest('.delete-payment-btn')) {
                const btn = e.target.closest('.delete-payment-btn');
                const id = btn.dataset.paymentId;
                if (!confirm('Delete payment? This cannot be undone.')) return;
                fetch(`/admin/bulk-payments/${id}/delete`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                }).then(r => {
                    if (!r.ok) throw r;
                    return r.json();
                }).then(() => location.reload())
                  .catch(() => alert('Failed to delete. Please try again.'));
            }
        });
    </script>
    <script>
        // ===== Modal injected content handlers =====
        document.addEventListener('change', function (e) {
            if (!e.target.classList.contains('invoice-checkbox')) return;

            const checkbox = e.target;
            const row = checkbox.closest('tr');
            if (!row) return;

            const amountInput = row.querySelector('.amount-input');
            const balance = parseFloat(checkbox.dataset.balance) || 0;

            // Read remaining amount from DOM (since content is dynamic)
            const remainingText = document.getElementById('remainingAmount')?.textContent || '0';
            const remainingAmount = parseFloat(remainingText.replace(/[^0-9.]/g, '')) || 0;

            if (checkbox.checked) {
                amountInput.disabled = false;
                amountInput.value = '0';
            } else {
                amountInput.disabled = true;
                amountInput.value = '0.00';
            }

            // updateTotals();
        });

        document.addEventListener('input', function (e) {
            if (!e.target.classList.contains('amount-input')) return;
            // updateTotals();
        });

        function updateTotals() {
            let total = 0;

            document.querySelectorAll('.amount-input:not(:disabled)').forEach(input => {
                total += parseFloat(input.value) || 0;
            });

            const remainingText = document.getElementById('remainingAmount')?.textContent || '0';
            const remainingAmount = parseFloat(remainingText.replace(/[^0-9.]/g, '')) || 0;

            const warning = document.getElementById('amountWarning');
            const matchBtn = document.getElementById('matchPaymentBtn');

            if (total > remainingAmount) {
                warning && (warning.style.display = 'block');
                matchBtn && (matchBtn.disabled = true);
            } else {
                warning && (warning.style.display = 'none');
                matchBtn && (matchBtn.disabled = false);
            }
        }
    </script>

@endpush