<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Water Payment Receipt</title>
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
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Water Payment Receipt</h1>
    <p style="margin: 5px 0;">Receipt #{{ $payment->reference_number }}</p>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->invoice->tenant->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Tenant ID</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">*** ***</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Contact Number</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->invoice->tenant->phone_number }}</td>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->invoice->property?->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Unit</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->invoice->house?->name??'-----' }}</td>
        </tr>
    </table>
</div>

<!-- Water Invoice Details Section -->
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
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Water Invoice Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Units Consumed</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $units_consumed ?? '-----' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Service Fee</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ setting('currency_symbol') . ' ' . number_format($service_fee ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Water Rate</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ setting('currency_symbol') . ' ' . number_format($rate ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Invoice Period</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->invoice->created_at?->format('F Y') ?? 'N/A' }}</td>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->payment_method ?? 'Not Specified' }}</td>
        </tr>

        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Reference Number</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->reference_number ?? '-----' }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Payment Date</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->paid_at?->format('M d,Y') ?? $payment->created_at->format('M d,Y') }}</td>
        </tr>
    </table>
</div>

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
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($payment->amount, 2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Outstanding Water Balance</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($totalOutstandingWater, 2) }}</td>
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
