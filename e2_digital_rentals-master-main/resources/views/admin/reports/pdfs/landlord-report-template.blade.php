<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Landlord Report</title>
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
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Landlord Income Report for {{ $landlord->name }} </h1>
    <p style="margin: 5px 0;">
        Period between {{ $start_date }} and {{ $end_date }}
    </p>
</div>

<!-- Rental Income Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Rental Income
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Unit</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Rent Payments</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Water Payments</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Rental Income Tax</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Net Income</th>
        </tr>
        </thead>
        <tbody>
        <!-- Sample row, duplicate as needed -->
        @foreach($paymentsSummary as $payment)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment['property'] ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $payment['unit'] ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payment['rent'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payment['water'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                    <strong>{{ setting('currency_symbol').' '.number_format($payment['landlord_commission'], 2) }}</strong>
                    <span class="text-muted fs-12px">({{ number_format($payment['commission'], 2) }}%)</span>
                </td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($payment['rent'] + $payment['water'] - $payment['landlord_commission'], 2) }}</td>
            </tr>
        @endforeach

        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="3" style="border: 1px solid #dee2e6; padding: 8px;">Subtotal</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($total_rent,2) }}</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($total_water,2) }}</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($paymentsSummary->sum('landlord_commission'),2) }}</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ number_format($total_rent + $total_water - $paymentsSummary->sum('landlord_commission'),2) }}</td>
        </tr>
        </tfoot>
    </table>
</div>

<!-- Expenses Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Expenses
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Description</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">House</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
        </tr>
        </thead>
        <tbody>
        <!-- Sample row, duplicate as needed -->
        @foreach($expenses as $expense)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $expense->description }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $expense->property?->name ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $expense->house?->name ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($expense->amount, 2) }}</td>
            </tr>
        @endforeach



        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="4" style="border: 1px solid #dee2e6; padding: 8px;">Subtotal</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($expenses->sum('amount'),2) }}</td>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Income</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($total_rent + $total_water,2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Expenses</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($expenses->sum('amount'),2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Rental Income Tax Deductions</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($paymentsSummary->sum('landlord_commission'),2) }}</td>
        </tr>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td style="border: 1px solid #dee2e6; padding: 8px;">Net Income</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($total_rent + $total_water - $paymentsSummary->sum('landlord_commission') - $expenses->sum('amount'),2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>This report was generated on <?php echo date('Y-m-d H:i:s'); ?></p>
    <p style="margin-top: 5px;">

    </p>
</div>
</body>
</html>
