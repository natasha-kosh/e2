<span class="tb-lead">{{ __('Last Invoice')}}: {{ $lease->last_invoice_date?->format('M d, Y') }}</span>
<span class="sub-text">
    Generation Day: {{ $lease->invoice_generation_day }}
</span>
{{--    <span class="sub-text">{{ __('Ends')}}: {{ $lease->end_date?->locale('fr_FR')->format('M d,Y') }}</span>--}}

