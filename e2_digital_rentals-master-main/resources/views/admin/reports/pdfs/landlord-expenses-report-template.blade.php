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

        /* Category header styling */
        .category-header {
            background-color: #f8f9fa;
            font-weight: bold;
            border: 1px solid #dee2e6;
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
    <h1 style="color: #2c3e50; font-size: 24px; margin: 0;">Landlord Expense Report</h1>
    <h5 style="color: #2c3e50; font-size: 18px; margin: 5px 0;">Landlord: {{ $landlord->name }}</h5>
    <p style="margin: 5px 0;">Period: {{ $start_date }} to {{ $end_date }}</p>
</div>

<!-- Categorized Expenses Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Expenses by Category
            </td>
        </tr>
    </table>

    @foreach($expenses->groupBy('category.name') as $categoryName=>$categoryExpenses)


        <div style="margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <!-- Category Header -->
                <tr class="category-header">
                    <td colspan="3" style="padding: 8px; background-color: #f8f9fa; font-weight: bold; border: 1px solid #dee2e6;">
                        {{ $categoryName }}
                    </td>
                </tr>

                <!-- Category Column Headers -->
                <tr style="background-color: #f8f9fa;">
                    <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left; width: 50%;">Description</th>
                    <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left; width: 25%;">Date</th>
                    <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right; width: 25%;">Amount</th>
                </tr>

                <!-- Category Expenses -->
                @foreach($categoryExpenses as $expense)
                    <tr>
                        <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $expense->description }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $expense->incurred_on?->format('M d, Y') }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                            {{ setting('currency_symbol') }} {{ number_format($expense->amount,2) }}
                        </td>
                    </tr>
                @endforeach

                <!-- Category Subtotal -->
                <tr style="background-color: #f8f9fa;">
                    <td colspan="2" style="border: 1px solid #dee2e6; padding: 8px; text-align: right; font-weight: bold;">
                        Category Total
                    </td>
                    <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right; font-weight: bold;">
                        {{ setting('currency_symbol') }} {{ number_format($categoryExpenses->sum('amount'),2) }}
                    </td>
                </tr>
            </table>
        </div>
    @endforeach
</div>

<!-- Summary Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Expense Summary
            </td>
        </tr>
    </table>
    <table style="width: 50%; border-collapse: collapse; margin-top: 10px; margin-left: auto;">
        @foreach($expenses->groupBy('category.name') as $category => $categoryExpenses)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px;">Total {{ $category }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
                    {{ setting('currency_symbol') }} {{ number_format($categoryExpenses->sum('amount'),2) }}
                </td>
            </tr>
        @endforeach
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td style="border: 1px solid #dee2e6; padding: 8px;">Total Expenses</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">
{{--                {{ setting('currency_symbol') }} {{ number_format($expenseCategories->flatten()->sum('amount'),2) }}--}}
                {{ setting('currency_symbol') }} {{ number_format($expenses->sum('amount'),2) }}
            </td>
        </tr>
    </table>
</div>

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>This report was generated on {{ date('Y-m-d H:i:s') }}</p>
{{--    <p style="margin-top: 5px;">Page {PAGE_NUM} of {PAGE_COUNT}</p>--}}
</div>
</body>
</html>
