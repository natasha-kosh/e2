<div class="nk-block" x-data="reports">
    <div class="card card-bordered card-stretch">
        <div class="card-inner-group">
            <div class="card-inner">
                <div class="row">
                    <div class="col-sm-3">
                        <select class="form-select" wire:model.live="landlord">
                            <option value="">{{ __('Select Landlord')}}</option>
                            @foreach($landlords as $landlord)
                                <option value="{{ $landlord->id }}">{{ $landlord->name }}</option>
                            @endforeach
                        </select>

                        @error('landlord') <span class="text-danger">{{ $message }}</span> @enderror


                    </div>

                    <div class="col-sm-3">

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
                    <div class="col-sm-3 me-auto">

                    </div>

                    <div class="col-sm-3 d-inline-flex align-items-center gap-2">
                        <x-button loading="{{__('Generating...')}}" wire:click="submit" class="btn btn-primary">
                            {{__('Generate Report')}}
                        </x-button>

                        @if($this->shouldExportPdf)
                            <a href="{{ route('admin.reports.landlord_income.pdf',
                                                [
                                                    'startDate' => $this->start_date,
                                                    'endDate' => $this->end_date,
                                                    'landlordId' => $this->landlordUser->id
                                                ]) }}"
                               class="btn btn-secondary" target="_blank">Print PDF</a>
                        @endif
                    </div>
                </div>

            </div><!-- .card-inner -->

            <div class="card-inner ">
                @if(count($paymentsSummary)>0)
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            <h5 class="nk-block-title">{{ __('Landlord Income Report')}}</h5>
                            <div class="nk-block-des">
                                <p>{{ __('Showing income for')}} <strong>{{ $landlord_name }}</strong>
                                    {{ __('for the month of')}} {{ $month_year }}</p>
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
                                    <th scope="col">{{ __('Rent Payment')}}</th>
                                    <th scope="col">{{ __('Water Payment')}}</th>
                                    <th scope="col">{{ __('Rental Income Tax')}}</th>
                                    <th class="text-end" scope="col">{{ __('Net Income')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($paymentsSummary as $payment)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $payment['property'] }}</td>
                                        <td>{{ $payment['unit'] }}</td>
                                        <td>{{ number_format($payment['rent'],2) }}</td>
                                        <td>{{ number_format($payment['water'],2) }}</td>
                                        <td>
                                            <strong>{{ number_format($payment['landlord_commission'],2) }}
                                            </strong>
                                            <span class="text-muted fs-12px"> ({{ number_format($payment['commission'],2) }}% )</span>
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($payment['rent'] + $payment['water'],2) }}
                                        </td>
                                    </tr>

                                @endforeach
                                <tr class="table-secondary">
                                    <th scope="row">{{ __('Total')}}</th>
                                    <td></td>
                                    <td></td>
                                    <td>{{ number_format($paymentsSummary->sum('rent'),2) }}</td>
                                    <td>{{ number_format($paymentsSummary->sum('water'),2) }}</td>
                                    <td>
                                        {{ number_format($paymentsSummary->sum('commission'),2) }}
                                        
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($paymentsSummary->sum('rent') + $paymentsSummary->sum('water') - $paymentsSummary->sum('landlord_commission'),2) }}
                                    </td>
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

                @if(count($expenses)>0)
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            <h6 class="nk-block-title">{{ __('Expenses Deductions')}}</h6>
                        </div>
                    </div><!-- .nk-block-head -->

                    <div class="nk-block">
                        <div class="card card-bordered card-stretch">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th colspan="2" scope="col">{{ __('Expense Description')}}</th>
                                    <th scope="col">{{ __('Property')}}</th>
                                    <th scope="col">{{ __('House')}}</th>

                                    <th class="text-end" scope="col">{{ __('Amount')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($expenses as $expense)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td colspan="2">{{ $expense->description }}</td>
                                        <td>{{ $expense->property->name??'' }}</td>
                                        <td>{{ $expense->house->name??'' }}</td>

                                        <td class="text-end">{{ number_format($expense->amount,2) }}</td>
                                    </tr>

                                @endforeach
                                <tr class="table-secondary">
                                    <th scope="row">{{ __('Total')}}</th>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end">{{ number_format($expenses->sum('amount'),2) }}</td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                @else
                    <div class="nk-block-head">
                        <div class="nk-block-head-content">
                            {{--                            <h5 class="nk-block-title text-muted px-3 text-center">No Expenses Found</h5>--}}
                        </div>
                    </div>

                @endif

                @if(count($expenses)>0 || count($paymentsSummary)>0)

                    <div class="nk-block">

                        <div class="card card-bordered bg-lighter">
                            <div class="card-inner">
                                <div class="team">
                                    <ul class="team-info">
                                        <li class="fw-bolder fs-16px">
                                            <span>{{ __('Total Income')}}</span><span>{{ number_format($paymentsSummary->sum('rent') + $paymentsSummary->sum('water'),2) }}</span>
                                        </li>
                                        <li class="fw-bolder fs-16px">
                                            <span>{{ __('Total Expenses')}}</span><span>{{ number_format($expenses->sum('amount'),2) }}</span>
                                        </li>
                                        <li class="fw-bolder fs-16px">
                                            <span>{{ __('Rental Income Tax Deductions')}}</span><span>{{ number_format( $paymentsSummary->sum('landlord_commission'),2) }}</span>
                                        </li>
                                        <hr/>
                                        <li class="fw-bolder fs-17px">
                                            <span>{{ __('Net Income')}}</span><span>{{ number_format($paymentsSummary->sum('rent') + $paymentsSummary->sum('water') - $paymentsSummary->sum('landlord_commission') - $expenses->sum('amount'),2) }}</span>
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
