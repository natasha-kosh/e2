<div>
<div class="mb-3">
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <em class="icon ni ni-file-text text-primary fs-4"></em>
                    </div>
                    <div>
                        <div class="text-muted small">Total Rent Invoices</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($totalInvoices, 2) }}</div>
                    </div>
                </div>
            
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <em class="icon ni ni-alert-circle text-danger fs-4"></em>
                    </div>
                    <div>
                        <div class="text-muted small">Unpaid</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($this->pendingInvoices, 2) }}</div>
                    </div>
                </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card-body d-flex align-items-center gap-3 py-2">
                    <div class="me-2">
                        <em class="icon ni ni-reload text-warning fs-4"></em>
                    </div>
                    <div>
                        <div class="text-muted small">Partially Paid</div>
                        <div class="fw-bold h6 mb-0">{{ number_format($this->partiallyPaidInvoices, 2) }}</div>
                    </div>
                </div>
            
        </div>
    </div>
</div>
<div class="clearfix"></div>
<div class="table-responsive">
    <table class="table table-striped border border-light mt-2">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Property</th>
            <th scope="col">House</th>
            <th scope="col">Date</th>
            <th scope="col">Total</th>
            <th scope="col">Paid</th>
            <th scope="col">Balance</th>
            <th scope="col">Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($this->invoices as $invoice)
            <tr>

                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $invoice->property?->name }}</td>
                <td>{{ $invoice->house?->name }}</td>
                <td>{{ $invoice->invoice_date->toDateString() }}</td>
                <td>{{ number_format($invoice->amount + $invoice->bills_amount, 2) }}</td>
                <td>{{ number_format($invoice->balance_paid, 2) }}</td>
                <td>{{ number_format(($invoice->balance_due), 2) }}</td>
                <td>
                    @include('admin.invoice.rent.partials.status', ['invoice' => $invoice])
                </td>


            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No Invoices found</td>
            </tr>
        @endforelse

        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $this->invoices->links() }}
    </div>
</div>
</div>
