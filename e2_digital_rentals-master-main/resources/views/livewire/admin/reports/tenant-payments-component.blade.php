<div class="nk-block" x-data="reports">
    <div class="card card-bordered card-stretch">
        <div class="card-inner-group">
            <div class="card-inner">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <x-tom-single-select
                                    wire:model="tenant_id"
                                    :options="$tenants"
                                    placeholder="Select Tenant"/>

                                @error('tenant_id')
                                <span class="text-danger">
                                                        {{ $message }}
                                                    </span>
                                @enderror

                            </div>
                        </div>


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
                            <a href="{{ route('admin.reports.tenant_ledger.pdf',
                                                [
                                                    'startDate' => $this->start_date,
                                                    'endDate' => $this->end_date,
                                                    'tenantId' => $this->tenantUser?->id
                                                ]) }}"
                               class="btn btn-secondary" target="_blank">Print PDF</a>
                        @endif
                    </div>
                </div>

            </div><!-- .card-inner -->


            <div class="card-inner">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h6 class="title nk-block-title">Approved Payments</h6>
                        </div>
                    </div><!-- .nk-block-between -->
                    <div class="nk-block mt-2">
                        <div class="card card-bordered card-stretch">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Property</th>
                                    <th scope="col">House</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($approvedPayments as $approvedPayment)
                                    <tr>
                                        <th scope="row">
                                            {{ $loop->iteration }}
                                        </th>
                                        <td>
                                            {{setting('currency_symbol').' '. number_format($approvedPayment->amount,2) }}
                                        </td>
                                        <td>
                                            {{ $approvedPayment->paid_at?->toDateString() }}
                                        </td>
                                        <td>
                                            {{ $approvedPayment->payment_method }}
                                        </td>

                                        <td>
                                            {{ $approvedPayment->reference_number }}
                                        </td>

                                        <td>{{ $approvedPayment->property?->name??'' }}</td>
                                        <td>{{ $approvedPayment->house?->name??'' }}</td>
                                    </tr>

                                @endforeach

                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
            <div class="card-inner">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h6 class="title nk-block-title">Pending Payments</h6>
                        </div>
                    </div><!-- .nk-block-between -->
                    <div class="nk-block mt-2">
                        <div class="card card-bordered card-stretch">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Property</th>
                                    <th scope="col">House</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($pendingPayments as $pendingPayment)
                                    <tr>
                                        <th scope="row">
                                            {{ $loop->iteration }}
                                        </th>
                                        <td>
                                            {{setting('currency_symbol').' '. number_format($pendingPayment->amount,2) }}
                                        </td>
                                        <td>
                                            {{ $pendingPayment->paid_at?->toDateString() }}
                                        </td>
                                        <td>
                                            {{ $pendingPayment->payment_method }}
                                        </td>

                                        <td>
                                            {{ $pendingPayment->reference_number }}
                                        </td>

                                        <td>{{ $pendingPayment->property?->name??'' }}</td>
                                        <td>{{ $pendingPayment->house?->name??'' }}</td>
                                    </tr>

                                @endforeach

                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
            <div class="card-inner">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h6 class="title nk-block-title">Cancelled Payments</h6>
                        </div>
                    </div><!-- .nk-block-between -->
                    <div class="nk-block mt-2">
                        <div class="card card-bordered card-stretch">
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Property</th>
                                    <th scope="col">House</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cancelledPayments as $cancelledPayment)
                                    <tr>
                                        <th scope="row">
                                            {{ $loop->iteration }}
                                        </th>
                                        <td>
                                            {{setting('currency_symbol').' '. number_format($cancelledPayment->amount,2) }}
                                        </td>
                                        <td>
                                            {{ $cancelledPayment->paid_at?->toDateString() }}
                                        </td>
                                        <td>
                                            {{ $cancelledPayment->payment_method }}
                                        </td>

                                        <td>
                                            {{ $cancelledPayment->reference_number }}
                                        </td>

                                        <td>{{ $cancelledPayment->property?->name??'' }}</td>
                                        <td>{{ $cancelledPayment->house?->name??'' }}</td>
                                    </tr>

                                @endforeach

                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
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
