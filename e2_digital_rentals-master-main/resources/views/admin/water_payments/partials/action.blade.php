<ul class="nk-tb-actions gx-1">

    <li>
        <div class="dropdown">
            <a href="#"
               class="dropdown-toggle btn btn-icon btn-trigger"
               data-bs-toggle="dropdown"><em
                    class="icon ni ni-more-h"></em>
            </a>


            <div
                class="dropdown-menu dropdown-menu-end">
                <ul class="link-list-opt no-bdr">
                    @can(config('permission.permissions.update_payments'))
                        <li>
                            <a href="javascript:void(0);"
                               x-data x-on:click="$dispatch('editWaterPayment', { id: '{{ $payment->id }}' })">
                                <em class="icon ni ni-edit-alt"></em>
                                <span>{{ __('Edit Payment')}}</span>
                            </a>
                        </li>
                    @endcan

                        <li>
                            <a href="{{ route('admin.receipts.water-payment-receipt',[$payment->id,'print_type'=>'a4']) }}" target="_blank">
                                <em class="icon ni ni-printer-fill"></em>
                                <span>{{ __('A4 Receipt')}}</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('admin.receipts.water-payment-receipt',[$payment->id,'print_type'=>'80mm']) }}" target="_blank">
                                <em class="icon ni ni-printer-fill"></em>
                                <span>{{ __('80MM Receipt')}}</span>
                            </a>
                        </li>

                    @can(config('permission.permissions.delete_payments'))

                        <li>
                            <a href="javascript:void(0);"
                               x-data x-on:click="$dispatch('deleteWaterPayment', { id: '{{ $payment->id }}' })">
                                <em class="icon ni ni-delete text-danger"></em>
                                <span class="text-danger">{{ __('Delete Payment')}}</span>
                            </a>
                        </li>
                    @endcan

                </ul>
            </div>


        </div>
    </li>

</ul>
