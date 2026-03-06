<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenant Payment History</title>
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

        /* Status badges */
        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
        }
        .status-approved {
            background-color: #e6f4ea;
            color: #1e7e34;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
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

<!-- Report Title -->
<div style="text-align: center; margin: 20px 0;">
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Tenant Payment History</h1>
    <h6 style="margin: 5px 0;">Tenant: {{ $tenant->name }}</h6>
    <h6 style="margin: 5px 0;">Period : {{ $start_date }} to {{ $end_date }}</h6>
</div>

<!-- Approved Payments Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Approved Payments
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Date</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">House</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Payment Method</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Reference</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($approvedPayments as $payment)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->paid_at->format('Y-m-d') }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->property?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->house?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->payment_method }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->reference_number }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($payment->amount,2) }}</td>
            </tr>
        @endforeach

        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="6" style="border: 1px solid #dee2e6; padding: 8px;">Subtotal</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($approvedPayments->sum('amount'),2) }}</td>
        </tr>
        </tfoot>
    </table>
</div>

<!-- Pending Payments Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Pending Payments
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Date</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">House</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Payment Method</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Reference</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pendingPayments as $p_payment)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $p_payment->paid_at->format('Y-m-d') }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $p_payment->property?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $p_payment->house?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $p_payment->payment_method }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $p_payment->reference_number }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($p_payment->amount,2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="6" style="border: 1px solid #dee2e6; padding: 8px;">Subtotal</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($pendingPayments->sum('amount'),2) }}</td>
        </tr>
        </tfoot>
    </table>
</div>

<!-- Cancelled Payments Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Cancelled Payments
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Date</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">House</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Payment Method</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Reference</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cancelledPayments as $c_payment)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $c_payment->paid_at->format('Y-m-d') }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $c_payment->property?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $c_payment->house?->name??'-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $c_payment->payment_method }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $c_payment->reference_number }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($c_payment->amount,2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="6" style="border: 1px solid #dee2e6; padding: 8px;">Subtotal</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($cancelledPayments->sum('amount'),2) }}</td>
        </tr>
        </tfoot>
    </table>
</div>

<!-- Summary Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Summary
            </td>
        </tr>
    </table>
    <table style="width: 50%; border-collapse: collapse; margin-top: 10px; margin-left: auto;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Approved Payments</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($approvedPayments->sum('amount'),2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Pending Payments</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($pendingPayments->sum('amount'),2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Cancelled Payments</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{setting('currency_symbol').' '. number_format($cancelledPayments->sum('amount'),2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>This report was generated on <?php echo date('Y-m-d H:i:s'); ?></p>

</div>
</body>
</html>
