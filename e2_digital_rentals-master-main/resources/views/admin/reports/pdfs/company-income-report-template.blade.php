<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rental Income Tax Report</title>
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

<!-- Report Title -->
<div style="text-align: center; margin: 20px 0;">
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Rental Income Tax Report</h1>
    <p style="margin: 5px 0;">Period: {{ $start_date }} to {{ $end_date }}</p>
</div>

<!-- Rental Income Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Rental Income and Tax Deductions
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">#</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">House</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Total Rent</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">MRI Tax</th>
        </tr>
        </thead>
        <tbody>
        @foreach($payments as $payment)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->property?->name??'' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment->house?->name??'' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payment->amount,2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                    {{ setting('currency_symbol').' '.number_format($payment->company_income_amount,2) }}
                    <span style="font-size: 10px; color: #666;">({{ $payment->commission }}%)</span>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="3" style="border: 1px solid #dee2e6; padding: 8px;">Total</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payments->sum('amount'),2) }}</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payments->sum('company_income_amount'),2) }}</td>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Rent Collections</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payments->sum('amount'),2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Rental Income Tax</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payments->sum('company_income_amount'),2) }}</td>
        </tr>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td style="border: 1px solid #dee2e6; padding: 8px;">Net Company Income</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payments->sum('amount')-$payments->sum('company_income_amount'),2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>This report was generated on {{ date('Y-m-d H:i:s') }}</p>
    <p style="margin-top: 5px;"></p>
</div>
</body>
</html>
