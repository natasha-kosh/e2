<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Outstanding Payments Report</title>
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
            <img src="{{ public_path('assets/images/logo.png') }}" alt="Company Logo" style="max-width: 200px; height: auto;">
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
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Outstanding Payments Report</h1>
    <p style="margin: 5px 0;">Generated on {{ now()->toDateTimeString() }}</p>
</div>

<!-- Outstanding Invoices Table -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Outstanding Invoices
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Type</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Invoice ID</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Tenant</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Property</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Unit</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Invoice Date</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Balance Due</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($invoices as $invoice)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">
                    @if($invoice->invoice_type === 'rent')
                        <span style="background-color: #007bff; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px;">Rent</span>
                    @else
                        <span style="background-color: #17a2b8; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px;">Water</span>
                    @endif
                </td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->invoice_id ?? $invoice->id }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->tenant?->name ?? 'Archived' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->property?->name ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->house?->name ?? '-----' }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $invoice->created_at?->format('d M, Y') }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($invoice->amount + $invoice->bills_amount, 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($invoice->balance_due, 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">{{ $invoice->status->value }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                    No outstanding invoices found
                </td>
            </tr>
        @endforelse
        </tbody>
        <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="7" style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Total Outstanding</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                {{ setting('currency_symbol') . ' ' . number_format($invoices->sum(fn($inv) => $inv->amount + $inv->bills_amount), 2) }}
            </td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                {{ setting('currency_symbol') . ' ' . number_format($invoices->sum('balance_due'), 2) }}
            </td>
            <td style="border: 1px solid #dee2e6; padding: 8px;"></td>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Invoices</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ $invoices->count() }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Rent Invoices</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ $invoices->where('invoice_type', 'rent')->count() }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Water Invoices</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ $invoices->where('invoice_type', 'water')->count() }}</td>
        </tr>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Balance Due</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol') . ' ' . number_format($invoices->sum('balance_due'), 2) }}</td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>This report was generated on {{ now()->toDateTimeString() }}</p>
</div>
</body>
</html>
