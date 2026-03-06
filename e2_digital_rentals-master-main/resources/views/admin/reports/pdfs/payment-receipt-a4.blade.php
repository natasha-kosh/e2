<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenant Payment Receipt</title>
    <style>
        /* Basic reset and common styles */
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }

        /* Force page breaks between sections if needed */
        .page-break {
            page-break-after: always;
        }

        /* Prevent table rows from breaking across pages */
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
<!-- Header Section -->
<table style="width: 100%; margin-bottom: 30px;">
    <tr>
        <td style="width: 50%; vertical-align: top;">
            <img src="{{ asset('assets/images/logo.png')}}?v={{ Cache::get('logo_version', '1') }}" alt="Company Logo" style="max-width: 200px; height: auto;">
        </td>
        <td style="width: 50%; text-align: right; vertical-align: top;">
            <h2 style="margin: 0; color: #2c3e50; font-size: 20px;">{{ setting('company_name') }}</h2>
            <p style="margin: 5px 0;">{{ setting('company_address') }}</p>
            <p style="margin: 5px 0;">Phone: {{ setting('company_phone') }}</p>
            <p style="margin: 5px 0;">Email: {{ setting('company_email') }}</p>
        </td>
    </tr>
</table>

<!-- Receipt Title -->
<div style="text-align: center; margin: 20px 0;">
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Payment Receipt</h1>
    <p style="margin: 5px 0;">Receipt #{{ $payment->payment_number }}</p>
    <p style="margin: 5px 0;">{{ $payment->created_at->toDateTimeString() }}</p>
   </div>

<!-- Tenant Details Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Tenant Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Name</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->tenant->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Tenant ID</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">*** ***</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Contact Number</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->tenant->phone_number }}</td>
        </tr>
    </table>
</div>

<!-- Property Details Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Property Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Property</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->property?->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Unit</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->house?->name??'-----' }}</td>
        </tr>
    </table>
</div>

<!-- Payment Details Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Payment Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Payment Method</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->payment_method }}</td>
        </tr>

        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Reference Number</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->reference_number }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Recorded By</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->recordedBy?->name??'System' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Payment Date</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->paid_at->format('M d,Y') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Invoice Period</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->paid_at->format('M d,Y') }}</td>
        </tr>


        <div class="receipt-row">
            <span></span>
            <span>{{ $payment->invoice?->invoice_date?->format('F Y') }}</span>
        </div>
    </table>
</div>
@php
    $rentPaid = $payment->amount;
    $waterPaid = $payment->water_paid ?? 0;
    $totalPaid = $rentPaid + $waterPaid;
@endphp
<!-- Balance Summary Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Balance Summary
            </td>
        </tr>
    </table>
    <table style="width: 50%; border-collapse: collapse; margin-top: 10px; margin-left: auto;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Paid Amount</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($totalPaid, 2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Outstanding Balance</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($payment->tenant?->outstanding_balance, 2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <div>Thank you for your payment!</div>
    <div>This is a computer generated receipt</div>
    <div>- Keep this receipt for your records -</div>
    <p style="margin-top: 10px;">Generated on <?php echo date('Y-m-d H:i:s'); ?></p>
</div>
</body>
</html>
