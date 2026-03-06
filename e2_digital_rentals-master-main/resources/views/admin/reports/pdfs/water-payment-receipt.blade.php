<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Water Payment Receipt</title>
    <style>
        /* Thermal printer optimized styles */
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            width: 80mm; /* Standard thermal paper width */
            margin: 0;
            padding: 10px 5px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .logo {
            max-width: 150px;
            height: auto;
            margin: 0 auto;
            display: block;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .receipt-details {
            margin: 10px 0;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .section {
            margin: 10px 0;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .bold {
            font-weight: bold;
        }

        .receipt-no {
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
        }

        /* Ensure clean breaks for thermal printing */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
<!-- Company Header -->
<div class="header">
    <img src="{{ asset('assets/images/logo.png')}}?v={{ Cache::get('logo_version', '1') }}" alt="Company Logo" class="logo">
    <div>{{ setting('company_name') }}</div>
    <div>{{ setting('company_address') }}</div>
    <div>Phone: {{ setting('company_phone') }}</div>
    <div>Email: {{ setting('company_email') }}</div>

</div>

<!-- Receipt Header -->
<div class="text-center">
    <div class="bold">WATER PAYMENT RECEIPT</div>
    <div class="receipt-no">Receipt #: {{ $payment->reference_number }}</div>
    <div>Date: {{ $payment->created_at->toDateTimeString() }}</div>
</div>

<!-- Customer Details Section -->
<div class="section">
    <div class="bold">TENANT DETAILS</div>
    <div class="receipt-details">
        <div>Name: {{ $payment->invoice->tenant->name }}</div>
        <div>ID: **** ****</div>
        <div>Contact: {{ $payment->invoice->tenant->phone_number }}</div>
    </div>
</div>

<!-- Property Details Section -->
<div class="section">
    <div class="bold">PROPERTY DETAILS</div>
    <div class="receipt-details">
        <div>Unit: {{ $payment->invoice->house?->name??'-----' }}</div>
        <div>Property: {{ $payment->invoice->property?->name }}</div>
    </div>
</div>

<!-- Payment Details Section -->
<div class="section">
    <div class="bold">PAYMENT DETAILS</div>
    <div class="receipt-details">
        <div class="receipt-row">
            <span>Payment Method:</span>
            <span>{{ $payment->payment_method ?? 'Not Specified' }}</span>
        </div>
        <div class="receipt-row">
            <span>Reference:</span>
            <span>{{ $payment->reference_number ?? '-----' }}</span>
        </div>
        <div class="receipt-row">
            <span>Payment Date:</span>
            <span>{{ $payment->paid_at?->format('M d,Y') ?? $payment->created_at->format('M d,Y') }}</span>
        </div>

        <div class="receipt-row">
            <span>Invoice Period:</span>
            <span>{{ $payment->invoice?->created_at?->format('F Y') ?? 'N/A' }}</span>
        </div>
    </div>
</div>
@php
    $units_consumed = $payment->invoice->waterReading->consumption?? 0;
    $service_fee = $payment->invoice->waterReading->service_fee ?? 0;
    $rate = $payment->invoice->waterReading->cost_per_unit  ?? 0;
    $totalOutstandingWater = $payment->invoice->tenant->waterInvoices()
       ->where('status', '!=', 'paid')
       ->get()
       ->sum(function ($inv) {
           return $inv->balance_due ?? (($inv->amount ?? 0) - ($inv->paid_amount ?? 0));
       });
@endphp
<!-- Water Details Section -->
<div class="section">
    <div class="bold">WATER DETAILS</div>
    <div class="receipt-details">
        <div class="receipt-row">
            <span>Units Consumed:</span>
            <span>{{ $units_consumed ?? '-----' }}</span>
        </div>
        <div class="receipt-row">
            <span>Service Fee:</span>
            <span>{{ setting('currency_symbol') . ' ' . number_format($service_fee ?? 0, 2) }}</span>
        </div>
        <div class="receipt-row">
            <span>Water Rate:</span>
            <span>{{ setting('currency_symbol') . ' ' . number_format($rate ?? 0, 2) }}</span>
        </div>
    </div>
</div>

<!-- Balance Section -->
<div class="section">
    <div class="bold">BALANCE SUMMARY</div>
    <div class="receipt-details">
        <div class="receipt-row">
            <span>Payment Amount:</span>
            <span>{{ setting('currency_symbol') . ' ' . number_format($payment->amount, 2) }}</span>
            
        </div>

        <div class="receipt-row bold">
            <span>Outstanding Service Bill Balance:</span>
            <span> {{ setting('currency_symbol') . ' ' . number_format($totalOutstandingWater, 2) }}</span>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    <div>Thank you for your payment!</div>
    <div>This is a computer generated receipt</div>
    <div>- Keep this receipt for your records -</div>
</div>
</body>
</html>
