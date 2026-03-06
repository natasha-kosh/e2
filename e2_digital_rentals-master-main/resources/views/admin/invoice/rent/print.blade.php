{{--<!DOCTYPE html>--}}
{{--<html>--}}
{{--<head>--}}
{{--    <meta charset="utf-8"/>--}}
{{--    <title>Invoice</title>--}}

{{--    <style>--}}
{{--        .invoice-box {--}}
{{--            max-width: 800px;--}}
{{--            margin: auto;--}}
{{--            padding: 30px;--}}
{{--            font-size: 16px;--}}
{{--            line-height: 24px;--}}
{{--            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;--}}
{{--            color: #555;--}}
{{--        }--}}

{{--        .invoice-box table {--}}
{{--            width: 100%;--}}
{{--            line-height: inherit;--}}
{{--            text-align: left;--}}
{{--        }--}}

{{--        .invoice-box table td {--}}
{{--            padding: 5px;--}}
{{--            vertical-align: top;--}}
{{--        }--}}

{{--        /*.invoice-box table tr td:nth-child(1) {*/--}}
{{--        /*    text-align: center;*/--}}
{{--        /*}*/--}}

{{--        /*.invoice-box table tr td:nth-child(2) {*/--}}
{{--        /*    text-align: right;*/--}}
{{--        /*}*/--}}

{{--        .invoice-box table tr.top table td {--}}
{{--            padding-bottom: 20px;--}}
{{--        }--}}

{{--        .invoice-box table tr.top table td.title {--}}
{{--            font-size: 45px;--}}
{{--            line-height: 45px;--}}
{{--            color: #333;--}}
{{--        }--}}

{{--        .invoice-box table tr.information table td {--}}
{{--            padding-bottom: 40px;--}}
{{--        }--}}

{{--        .invoice-box table tr.heading td {--}}
{{--            background: #eee;--}}
{{--            border-bottom: 1px solid #ddd;--}}
{{--            font-weight: bold;--}}
{{--        }--}}

{{--        .invoice-box table tr.details td {--}}
{{--            padding-bottom: 20px;--}}
{{--        }--}}

{{--        .invoice-box table tr.item td {--}}
{{--            border-bottom: 1px solid #eee;--}}
{{--        }--}}

{{--        .invoice-box table tr.item.last td {--}}
{{--            border-bottom: none;--}}
{{--        }--}}

{{--        .invoice-box table tr.total td:nth-child(3) {--}}
{{--            border-top: 2px solid #eee;--}}
{{--            font-weight: bold;--}}
{{--        }--}}

{{--        @media only screen and (max-width: 600px) {--}}
{{--            .invoice-box table tr.top table td {--}}
{{--                width: 100%;--}}
{{--                display: block;--}}
{{--                text-align: center;--}}
{{--            }--}}

{{--            .invoice-box table tr.information table td {--}}
{{--                width: 100%;--}}
{{--                display: block;--}}
{{--                text-align: center;--}}
{{--            }--}}
{{--        }--}}

{{--        /** RTL **/--}}
{{--        .invoice-box.rtl {--}}
{{--            direction: rtl;--}}
{{--            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;--}}
{{--        }--}}

{{--        .invoice-box.rtl table {--}}
{{--            text-align: right;--}}
{{--        }--}}

{{--        .invoice-box.rtl table tr td:nth-child(2) {--}}
{{--            text-align: left;--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}

{{--<body>--}}
{{--<div class="invoice-box">--}}
{{--    <table cellpadding="0" cellspacing="0">--}}
{{--        <tr class="top">--}}
{{--            <td colspan="2">--}}
{{--                <table>--}}
{{--                    <tr>--}}
{{--                        <td style="text-align: left;align-content: start;">--}}
{{--                            <h2>{{ __('Rental Invoice')}}</h2>--}}
{{--                        </td>--}}

{{--                        <td style="text-align: right;">--}}
{{--                            {{ __('Invoice')}} #: {{ $invoice->invoice_id }}<br/>--}}
{{--                            {{ __('Created')}}: {{ $invoice->created_at->format('F d,Y') }}<br/>--}}

{{--                        </td>--}}
{{--                    </tr>--}}
{{--                </table>--}}
{{--            </td>--}}
{{--        </tr>--}}

{{--        <tr class="information">--}}
{{--            <td colspan="2">--}}
{{--                <table>--}}
{{--                    <tr>--}}
{{--                        <td>--}}
{{--                            {{ $invoice->tenant?->name }}<br/>--}}
{{--                            {{ $invoice->tenant?->email }}<br/>--}}
{{--                            {{ $invoice->tenant?->phone }}<br/>--}}
{{--                            {{ $invoice->tenant?->address }}--}}
{{--                        </td>--}}

{{--                        <td style="text-align: right;">--}}
{{--                            {{ setting('company_name') }}<br/>--}}
{{--                            {{ setting('company_email') }}<br/>--}}
{{--                            {{ setting('company_phone') }}<br/>--}}
{{--                            {{ setting('company_address') }}--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                </table>--}}
{{--            </td>--}}
{{--        </tr>--}}


{{--        <tr class="heading">--}}
{{--            <td>Item</td>--}}

{{--            <td style="text-align: right;">{{ __('Price')}}</td>--}}
{{--        </tr>--}}

{{--        <tr class="item">--}}
{{--            <td>{{ __('Rent')}}</td>--}}
{{--            <td style="text-align: right;">{{ setting('currency_symbol').' '.number_format($invoice->amount,2) }}</td>--}}
{{--        </tr>--}}

{{--        @foreach($invoice->bills as $item)--}}
{{--            <tr class="item">--}}
{{--                <td>{{ $item['name'] }}</td>--}}
{{--                <td style="text-align: right;">{{ setting('currency_symbol').' '.number_format($item['amount'],2) }}</td>--}}
{{--            </tr>--}}

{{--        @endforeach--}}

{{--        <tr class="item last">--}}
{{--            <td>&nbsp;</td>--}}
{{--            <td style="text-align: right;">&nbsp;</td>--}}
{{--        </tr>--}}

{{--        <tr class="total">--}}
{{--            <td></td>--}}
{{--            <td style="text-align: right">--}}
{{--                {{ __('Total Due')}}--}}
{{--                : {{ setting('currency_symbol').' '.number_format(($invoice->amount+ $invoice->bills_amount),2) }}--}}
{{--            </td>--}}

{{--        </tr>--}}
{{--        <tr class="total">--}}
{{--            <td></td>--}}
{{--            <td style="text-align: right">--}}
{{--                {{ __('Paid Amount:')}} {{ setting('currency_symbol').' '.number_format($invoice->paid_amount,2) }}--}}
{{--            </td>--}}
{{--        </tr>--}}
{{--        <tr class="total">--}}
{{--            <td></td>--}}
{{--            <td style="text-align: right">--}}
{{--                {{ __('Balance Due')}}: {{ setting('currency_symbol').' '.number_format($invoice->balance_due,2) }}--}}
{{--            </td>--}}

{{--        </tr>--}}


{{--        @if($invoice->invoice_notes)--}}

{{--            <tr>--}}
{{--                <td colspan="2">--}}
{{--                    {!! $invoice->invoice_notes  !!}--}}
{{--                </td>--}}
{{--            </tr>--}}
{{--        @endif--}}

{{--  --}}

{{--    </table>--}}
{{--</div>--}}
{{--</body>--}}
{{--</html>--}}

    <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenant Invoice</title>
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
            <img src="{{ asset('assets/images/logo.png')}}?v={{ Cache::get('logo_version', '1') }}" alt="Company Logo"
                 style="max-width: 200px; height: auto;">
        </td>
        <td style="width: 50%; text-align: right; vertical-align: top;">
            <h2 style="margin: 0; color: #2c3e50; font-size: 20px;">{{ setting('company_name') }}</h2>
            <p style="margin: 5px 0;">{{ setting('company_address') }}</p>
            <p style="margin: 5px 0;">Phone: {{ setting('company_phone') }}</p>
            <p style="margin: 5px 0;">Email: {{ setting('company_email') }}</p>
        </td>
    </tr>
</table>

<!-- Invoice Details -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 50%;">
                <strong>Invoice ID:</strong> {{ $invoice->invoice_id }}
            </td>
            <td style="width: 50%; text-align: right;">
                <strong>Invoice Date:</strong> {{$invoice->created_at->format('F d,Y') }}
            </td>
        </tr>
    </table>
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
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->tenant?->name }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Tenant Email</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->tenant?->email }}</td>
        </tr>

        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Tenant Phone</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->tenant?->phone_number }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Property</td>
            <td style="border: 1px solid #dee2e6; padding: 8px;">{{ $invoice->property?->name }}
                - {{ $invoice->house?->name }}</td>
        </tr>
    </table>
</div>

<!-- Invoice Items Section -->
<div style="margin: 20px 0;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                Invoice Details
            </td>
        </tr>
    </table>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 40px;">No.</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: left;">Bill Description</th>
            <th style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">Amount</th>
        </tr>
        </thead>
        <tbody>

        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 5%; min-width: 30px;">1</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; width: 70%;">House rent bill for month {{ $invoice->invoice_date?->format('F Y') }}</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right; width: 25%; min-width: 80px;">{{ setting('currency_symbol').' '.number_format($invoice->amount,2) }}</td>
        </tr>
        @foreach($invoice->bills as $item)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center; width: 5%; min-width: 30px;">{{ $loop->iteration+1 }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; width: 70%;">{{ $item['name'] }}</td>
                <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right; width: 25%; min-width: 80px;">{{ setting('currency_symbol').' '.number_format($item['amount'],2) }}</td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>

<!-- Invoice Summary Section -->
<div style="margin: 20px 0;">
    <table style="width: 50%; border-collapse: collapse; margin-left: auto;">
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Invoice Total</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format(($invoice->amount+ $invoice->bills_amount),2) }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #dee2e6; padding: 8px;">Amount Paid</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($invoice->paid_amount,2) }}</td>
        </tr>
        <tr style="font-weight: bold;">
            <td style="border: 1px solid #dee2e6; padding: 8px;">Balance to Pay</td>
            <td style="border: 1px solid #dee2e6; padding: 8px; text-align: right;">{{ setting('currency_symbol').' '.number_format($invoice->balance_due,2) }}</td>
        </tr>
    </table>
</div>

<!-- Invoice Notes Section -->
@if($invoice->notes)
    <div style="margin: 20px 0;">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
            <tr>
                <td style="background-color: #2c3e50; color: white; padding: 8px; font-weight: bold; font-size: 14px;">
                    Invoice Notes
                </td>
            </tr>
        </table>
        <div style="border: 1px solid #dee2e6; padding: 8px; min-height: 50px;">
            {{ $invoice->notes ?? '' }}
        </div>
    </div>
@endif

<!-- Footer -->
<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>Invoice generated on <?php echo date('Y-m-d H:i:s'); ?></p>
    <p style="margin-top: 5px;">Thank you for your business!</p>
</div>
</body>
</html>
