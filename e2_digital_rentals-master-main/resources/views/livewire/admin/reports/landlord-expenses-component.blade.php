<div class="nk-block" x-data="reports">
    <div class="card card-bordered card-stretch">
        <div class="card-inner-group">
            <div class="card-inner">

                <div class="row g-3 mb-2 d-flex align-items-center">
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

                    <div class="col-md-3 ">
                        <select class="form-select" id="landlord" wire:model.live="landlord_id">
                            <option value="">Select Landlord</option>
                            @foreach($landlords as $landlord)
                                <option value="{{$landlord->id}}">{{$landlord->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-3 d-flex align-items-center gap-2">
                        <x-button loading="{{__('Generating...')}}" wire:click="fetchReport" class="btn btn-primary">
                            {{__('Generate Report')}}
                        </x-button>

                        @if($this->showExportPdf)
                            <a href="{{ route('admin.reports.landlord_expenses.pdf',
                                [
                                    'startDate' => $start_date,
                                    'endDate' => $end_date,
                                    'landlordId' => $landlord_id
                                ]) }}"
                               class="btn btn-secondary" target="_blank">Print PDF</a>
                        @endif
                    </div>
                </div>

            </div>

            <div class="card-inner">
                <div class="nk-block-head">
                    <div class="nk-block-head-content">
                        <h5 class="nk-block-title">{{ __('Landlord Expenses')}}</h5>
                        <div class="nk-block-des mb-4">
                            <p>Landlord <strong>{{ $this->landlordUser?->name }}</strong>
                                {{ __('expenses report for expenses incurred between')}}
                                <strong>{{$start_date}}</strong> {{ __('and')}}
                                <strong>{{$end_date}}</strong></p>
                        </div>
                    </div>

                    @forelse($expenses->groupBy('category.name') as $categoryName=>$categoryExpenses)

                        <table class="table table-bordered pb-0">
                            <thead>
                            <tr>
                                <th colspan="3" class="bg-light">{{$categoryName}}</th>
                            </tr>
                            <tr>
                                <th class="w-75">{{ __('Expense')}}</th>
                                <th>{{ __('Date Incurred')}}</th>
                                <th>{{ __('Amount')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categoryExpenses as $expense)
                                <tr>
                                    <td class="w-75">{{$expense->description}}</td>
                                    <td>{{$expense->incurred_on?->format('M d, Y')}}</td>
                                    <td>{{$expense->amount}}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" class="text-right font-weight-bold"> {{ __('Sub Total')}}
                                </td>

                                <td class="font-weight-bold">{{$categoryExpenses->sum('amount')}}</td>
                            </tr>


                            </tbody>
                        </table>
                    @empty
                        <div class="alert alert-warning mt-3 mb-3">
                            {{ __('No expenses found for the selected period and landlord.')}}
                        </div>

                    @endforelse
                    @if(count($expenses) > 0)

                        <table class="table table-bordered">
                            <tbody>


                            <tr>
                                <td colspan="3" class="fw-bolder text-end">{{ __('Total')}}

                                    <span class="text-end">{{ number_format($expenses->sum('amount'),2) }}</span>
                                </td>
                            </tr>

                            </tbody>
                        </table>

                    @endif


                </div><!-- .nk-block-head -->
            </div>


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
