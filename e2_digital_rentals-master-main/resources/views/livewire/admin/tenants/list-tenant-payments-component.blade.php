<div>
<div class="mb-3">
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <em class="icon ni ni-wallet text-primary fs-4"></em>
                    </div>
                    <div>
                        <div class="text-muted small">Total Payments</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($totalPayments, 2) }}</div>
                    </div>
                </div>
            
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <em class="icon ni ni-home text-danger fs-4"></em>
                    </div>
                    <div>
                        <div class="text-muted small">Rent Payments</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($this->rentPayments, 2) }}</div>
                    </div>
                </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <svg class="text-info" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                            <path d="M12 2s-6 6.5-6 10.5A6 6 0 0012 21a6 6 0 006-8.5C18 8.5 12 2 12 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-muted small">Water Payments</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($this->waterPayments, 2) }}</div>
                    </div>
                </div>
            
        </div>
    </div>
</div>
<div class="clearfix mb-4"></div>
<div class="table-responsive">


    <table class="table table-striped border border-light">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Invoice Type</th>
            <th scope="col">Amount</th>
            <th scope="col">Paid on</th>
            <th scope="col">Method</th>
            <th scope="col">Reference</th>
            <th scope="col">Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($this->payments as $payment)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>
                    @if($payment->payment_type === 'rent')
                        <span class="badge badge-sm badge-dot has-bg bg-primary d-inline-flex align-items-center">Rent</span>
                    @else
                        <span class="badge badge-sm badge-dot has-bg bg-info d-inline-flex align-items-center">Water</span>
                    @endif
                </td>
                <td>{{ number_format($payment->amount,2) }}</td>
                <td>{{ $payment->paid_at->toDateString() }}</td>
                <td>{{ $payment->payment_method }}</td>
                <td>
                    @include('admin.payments.partials.payment_reference', ['payment' => $payment])
                </td>
                <td>
                    @include('admin.payments.partials.status', ['payment' => $payment])
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No payments found</td>
            </tr>
        @endforelse

        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $this->payments->links() }}
    </div>
</div>
</div>
