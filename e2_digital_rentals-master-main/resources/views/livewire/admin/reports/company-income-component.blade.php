<div class="nk-block" x-data="reports">
    <div class="card card-bordered card-stretch">
        <div class="card-inner-group">
            <div class="card-inner">
                <div class="row">
                    <div class="col-sm-3 me-auto">

                        <div class="form-control-wrap">
                            <div class="form-icon form-icon-left">
                                <em class="icon ni ni-calendar"></em>
                            </div>
                            <input type="text" class="form-control bg-white"
                                   placeholder="Select period"
                                   id="range-piker"
                                   readonly
                                   x-ref="picker">
                        </div>
                        @if($errors->hasAny(['start_date', 'end_date']))
                            <span class="text-danger">
                                {{ __('Select start and end date') }}
                            </span>

                        @endif
                    </div>

                    <div class="col-sm-3 d-inline-flex align-items-center gap-2">
                        <x-button loading="{{__('Generating...')}}" wire:click="submit" class="btn btn-primary">
                            {{__('Generate Report')}}
                        </x-button>

                        @if($this->shouldExportPdf)
                            <a href="{{ route('admin.reports.company_income.pdf',
                                                [
                                                    'startDate' => $this->start_date,
                                                    'endDate' => $this->end_date,
                                                ]) }}"
                               class="btn btn-secondary" target="_blank">Print PDF</a>
                        @endif
                    </div>

                </div>

            </div><!-- .card-inner -->

            {{ $start_date }} , {{ $end_date }}
            <div class="card-inner ">
                @if(count($payments)>0)
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            <h5 class="nk-block-title">{{ __('Tax Remittance Report')}}</h5>
                            <div class="nk-block-des">
                                <p>{{ __('Showing company income for the month of')}} {{ $month_year }}</p>
                            </div>
                        </div>
                    </div><!-- .nk-block-head -->

                    <div class="nk-block-head ">
                        <div class="nk-block-head-content">
                            <h6 class="nk-block-title">{{ __('Rental Income and Deductions')}}</h6>
                        </div>
                    </div><!-- .nk-block-head -->

                    <div class="nk-block ">
                        <div class="card card-bordered card-stretch">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">{{ __('Property')}}</th>
                                    <th scope="col">{{ __('House')}}</th>
                                    <th scope="col">{{ __('Total Rent')}}</th>
                                    <th class="text-end" scope="col">{{ __('MRI Tax')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($payments as $payment)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $payment->property->name??'' }}</td>
                                        <td>{{ $payment->house->name??'' }}</td>
                                        <td>{{ number_format($payment->amount,2) }}</td>
                                        <td class="text-end">{{ number_format($payment->company_income_amount,2) }}
                                            <span class="text-muted fs-10px">
                                                ({{ $payment->commission }}%)
                                            </span>
                                        </td>
                                    </tr>

                                @endforeach
                                <tr class="table-secondary">
                                    <th scope="row">{{ __('Total')}}</th>
                                    <td></td>
                                    <td></td>
                                    <td>{{ number_format($payments->sum('amount'),2) }}</td>
                                    <td class="text-end">{{ number_format( $payments->sum('company_income_amount'),2) }}</td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>



                @else
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            {{--                            <h5 class="nk-block-title text-muted px-3 text-center">No Payments Found</h5>--}}
                        </div>
                    </div>

                @endif

                @if(count($payments)>0)

                    <div class="nk-block">

                        <div class="card card-bordered bg-lighter">
                            <div class="card-inner">
                                <div class="team">
                                    <ul class="team-info">
                                        <li class="fw-bolder fs-16px">
                                            <span>{{ __('Total Rent Collections')}}</span><span>{{ number_format($payments->sum('amount'),2) }}</span>
                                        </li>
                                        
                                        <li class="fw-bolder fs-16px">
                                            <span>{{ __('Income Tax to Pay')}}</span><span>{{ number_format($payments->sum('company_income_amount'),2) }}</span>
                                        </li>
                                        <hr/>
                                        <li class="fw-bolder fs-17px">
                                            <span>{{ __('Net Company Income')}}</span><span>{{ number_format($payments->sum('amount') - $payments->sum('company_income_amount'), 2)}}</span>
                                        </li>
                                    </ul>

                                </div><!-- .team -->
                            </div><!-- .card-inner -->
                        </div><!-- .card -->


                    </div>


                @endif

            </div><!-- .card-inner -->

        </div><!-- .card-inner-group -->
    </div><!-- .card -->
</div><!-- .nk-block -->

@script
<script>
    Alpine.data('reports', () => ({

        date_filter: '',
        from_date_filter: null,
        to_date_filter: null,

        init() {
            this.picker = $(this.$refs.picker).daterangepicker({
                autoUpdateInput: false, // This is key - prevents automatic date setting
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            this.picker.on('apply.daterangepicker', (ev, picker) => {
                this.from_date_filter = picker.startDate.format('YYYY-MM-DD');
                this.to_date_filter = picker.endDate.format('YYYY-MM-DD');

                // Update the input value
                $(this.$refs.picker).val(
                    picker.startDate.format('YYYY-MM-DD') + ' - ' +
                    picker.endDate.format('YYYY-MM-DD')
                );

                $wire.set('start_date', this.from_date_filter);
                $wire.set('end_date', this.to_date_filter);
            });

            this.picker.on('cancel.daterangepicker', (ev, picker) => {
                this.resetFilters();
                $(this.$refs.picker).val(''); // Clear the input value
            });
        },


        resetFilters() {
            this.from_date_filter = null;
            this.to_date_filter = null;
            $(this.$refs.picker).val('');
            $wire.set('start_date', null);
            $wire.set('end_date', null);

        },

    }));
</script>
@endscript
