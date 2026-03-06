@if($type === 'rent')
    <a href="{{ route('admin.rent-invoice.show', $invoice_id) }}" target="_blank">
        Invoice #:{{ $payment->invoice?->invoice_id }}
    </a>
@else
    <a href="{{ route('admin.water-invoice.show', $invoice_id) }}" target="_blank">
        Water Invoice #:{{ $payment->water_bill_invoice_id ?? $payment->id }}
    </a>
@endif