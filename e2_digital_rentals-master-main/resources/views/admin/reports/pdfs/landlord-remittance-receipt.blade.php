<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Landlord Remittance Receipt</title>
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
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Landlord Remittance Receipt</h1>
    <p style="margin: 5px 0;">Receipt #{{ $remittance?->remittance_number }}</p>
    <p style="margin: 5px 0;">{{ $remittance->created_at->toDateTimeString() }}</p>
</div>

<!-- Landlord Details Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Landlord Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Name</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->landlord?->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Phone Number</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->landlord?->phone_number }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Email</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->landlord?->email }}</td>
        </tr>
    </table>
</div>

<!-- Remittance Details Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Remittance Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 30%;">Period From</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->period_from->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Period To</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->period_to->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Paid On</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->paid_on->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Payment Method</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->payment_method }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Payment Reference</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->payment_reference }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Payment Remarks</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $remittance->remarks ?? 'N/A' }}</td>
        </tr>
    </table>
</div>

<!-- Balance Summary Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Remittance Summary
            </td>
        </tr>
    </table>
    <table style="width: 50%; border-collapse: collapse; margin-top: 10px; margin-left: auto;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Amount Paid</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($remittance->amount, 2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <div>Thank you for your continued partnership!</div>
    <div>This is a computer generated receipt</div>
    <div>- Keep this receipt for your records -</div>
    <p style="margin-top: 10px;">Generated on <?php echo date('Y-m-d H:i:s'); ?></p>
</div>
</body>
</html>
