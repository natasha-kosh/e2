@extends('layouts.tenant_layout')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">{{ __('Tenant Dashboard')}}</h3>
                                <div class="nk-block-des text-soft">
                                    <p>{{ __('Hello ')}}{{ auth()->user()->name }}
                                        ,{{ __('welcome to your rental portal.')}}</p>
                                </div>
                            </div><!-- .nk-block-head-content -->
                            <div class="nk-block-head-content">

                            </div><!-- .nk-block-head-content -->
                        </div><!-- .nk-block-between -->
                    </div><!-- .nk-block-head -->


                    <div class="nk-block">
                        <div class="card card-bordered">
                            <div class="card-inner-group">
                                <div class="card-inner">
                                    <div class="row gy-gs">
                                        <div class="col-lg-6">
                                            <div class="nk-iv-wg3">
                                                <div class="nk-iv-wg3-title">{{ __('Credits')}}</div>
                                                <div class="nk-iv-wg3-group  flex-lg-nowrap gx-4">
                                                    <div class="nk-iv-wg3-sub">
                                                        <div class="nk-iv-wg3-amount">
                                                            <div
                                                                class="number">{{ setting('currency_symbol') }} {{ number_format(auth()->user()->overpayment()->amount??0,2) }}

                                                            </div>
                                                        </div>
                                                        <div
                                                            class="nk-iv-wg3-subtitle">{{ __('Current Overpayment')}}</div>
                                                    </div>
                                                    <div class="nk-iv-wg3-sub">
                                                        <span class="nk-iv-wg3-plus text-soft"><em
                                                                class="icon ni ni-plus"></em></span>
                                                        <div class="nk-iv-wg3-amount">
                                                            <div
                                                                class="number-sm">{{ setting('currency_symbol') }} {{ number_format(auth()->user()->overpayment()->amount??0.0,1) }}</div>
                                                        </div>
                                                        <div class="nk-iv-wg3-subtitle">{{ __('Pending proofs')}} <em
                                                                class="icon ni ni-info-fill" data-bs-toggle="tooltip"
                                                                data-bs-placement="right"
                                                                title="pending payment proofs"></em>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- .col -->
                                        <div class="col-lg-6">
                                            <div class="nk-iv-wg3">
                                                <div class="nk-iv-wg3-title">{{ __('Outstanding Payments')}}</div>
                                                <div class="nk-iv-wg3-group  flex-lg-nowrap gx-4">
                                                    <div class="nk-iv-wg3-sub">
                                                        <div class="nk-iv-wg3-amount">
                                                            <div
                                                                class="number">{{ setting('currency_symbol') }} {{ number_format($outstanding_balances,2) }}

                                                            </div>
                                                        </div>
                                                        <div class="nk-iv-wg3-subtitle">{{ __('Total arrears')}}</div>
                                                    </div>
                                                    <div class="nk-iv-wg3-sub">
                                                        <span class="nk-iv-wg3-plus text-soft"><em
                                                                class="icon ni ni-plus"></em></span>
                                                        <div class="nk-iv-wg3-amount">
                                                            <div
                                                                class="number-sm">{{ setting('currency_symbol') }} {{ number_format($outstanding_balances_due_this_month,2) }}</div>
                                                        </div>
                                                        <div class="nk-iv-wg3-subtitle">{{ __('Due this month')}} <em
                                                                class="icon ni ni-info-fill" data-bs-toggle="tooltip"
                                                                data-bs-placement="right"
                                                                title="{{ __('Total arrears due this month')}}"></em>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- .col -->

                                    </div><!-- .row -->
                                </div><!-- .card-inner -->
                                <div class="card-inner">
                                    <ul class="nk-iv-wg3-nav">
                                        <li>
                                            <a href="{{ route('tenant.invoices.index') }}"><em
                                                    class="icon ni ni-notes-alt"></em>
                                                <span>{{ __('My Invoices')}}</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="{{ route('tenant.payments.index') }}"><em
                                                    class="icon ni ni-report-profit"></em>
                                                <span>{{ __('Payment History')}}</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('tenant.support-tickets.index') }}"><em
                                                    class="icon ni ni-help"></em>
                                                <span>{{ __('Support Ticket')}}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div><!-- .card-inner -->
                            </div><!-- .card-inner-group -->
                        </div><!-- .card -->
                    </div><!-- .nk-block -->


                    <!-- Active leases for the tenant -->
                    <div class="nk-block nk-block-lg">
                        <div class="nk-block-head-sm">
                            <div class="nk-block-between">
                                <div class="nk-block-head-content">
                                    <h5 class="nk-block-title">{{ __('Active Leases')}} <span class="count text-base">({{ count($activeLeases) }})</span>
                                    </h5>
                                </div>

                            </div>
                        </div>
                        <div class="nk-iv-scheme-list">
                            @foreach($activeLeases as $lease)
                                <div class="nk-iv-scheme-item">
                                    <div class="nk-iv-scheme-icon is-done">
                                        <em class="icon ni ni-offer"></em>
                                    </div>
                                    <div class="nk-iv-scheme-info">
                                        <div
                                            class="nk-iv-scheme-name">{{ __('Lease for')}} {{ $lease->property->name }} {{ $lease->house->name }}</div>
                                        <div class="nk-iv-scheme-desc">{{ __('Recurring Rent')}} - <span
                                                class="amount">{{ number_format($lease->rent,2) }}</span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-term">
                                        <div class="nk-iv-scheme-start nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Start Date')}}</span>
                                            <span
                                                class="nk-iv-scheme-value date">{{ $lease->start_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="nk-iv-scheme-end nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('End Date')}}</span>
                                            <span class="nk-iv-scheme-value date">{{ __('Still Active')}} </span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-amount">
                                        <div class="nk-iv-scheme-amount-a nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Recurring Rent')}}</span>
                                            <span
                                                class="nk-iv-scheme-value amount">{{ number_format($lease->rent,2) }}</span>
                                        </div>
                                        <div class="nk-iv-scheme-amount-b nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Static Bills')}}</span>
                                            <span
                                                class="nk-iv-scheme-value amount">{{ number_format($lease->bills_sum_amount,2) }} </span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-more">
                                        <a class="btn btn-icon btn-lg btn-round btn-trans"
                                           href="">
                                            <em class="icon ni ni-forward-ios"></em>
                                        </a>
                                    </div>
                                </div><!-- .nk-iv-scheme-item -->
                            @endforeach


                        </div>
                    </div><!-- .nk-block -->

                    <!-- Archived leases for the tenant -->

                    <div class="nk-block nk-block-lg">
                        <div class="nk-block-head-sm">
                            <div class="nk-block-between">
                                <div class="nk-block-head-content">
                                    <h5 class="nk-block-title">{{ __('Past Leases')}} <span class="count text-base">({{ count($archivedLeases) }})</span>
                                    </h5>
                                </div>

                            </div>
                        </div>
                        <div class="nk-iv-scheme-list">
                            @foreach($archivedLeases as $archivedLease)
                                <div class="nk-iv-scheme-item">
                                    <div class="nk-iv-scheme-icon is-done">
                                        <em class="icon ni ni-offer"></em>
                                    </div>
                                    <div class="nk-iv-scheme-info">
                                        <div
                                            class="nk-iv-scheme-name">{{ $archivedLease->property->name }} {{ $archivedLease->house->name }}</div>
                                        <div class="nk-iv-scheme-desc">


                                            {{ $archivedLease->deleted_at->diffForHumans() }}


                                            <span class="amount"></span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-term">
                                        <div class="nk-iv-scheme-start nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Start Date')}}</span>
                                            <span
                                                class="nk-iv-scheme-value date">{{ $archivedLease->start_date->format('M d ,Y') }}</span>
                                        </div>
                                        <div class="nk-iv-scheme-end nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('End Date')}}</span>
                                            <span
                                                class="nk-iv-scheme-value date">{{ $archivedLease->deleted_at->format('M d ,Y') }}</span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-amount">
                                        <div class="nk-iv-scheme-amount-a nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Rent')}}</span>
                                            <span
                                                class="nk-iv-scheme-value amount">{{ number_format($archivedLease->rent,2) }}</span>
                                        </div>
                                        <div class="nk-iv-scheme-amount-b nk-iv-scheme-order">
                                            <span class="nk-iv-scheme-label text-soft">{{ __('Static Bills')}}</span>
                                            <span
                                                class="nk-iv-scheme-value amount">{{ number_format($archivedLease->bills_sum_amount,2) }} </span>
                                        </div>
                                    </div>
                                    <div class="nk-iv-scheme-more">
                                        <a class="btn btn-icon btn-lg btn-round btn-trans"
                                           href=""><em
                                                class="icon ni ni-forward-ios"></em></a>
                                    </div>
                                </div><!-- .nk-iv-scheme-item -->
                            @endforeach


                        </div>
                    </div><!-- .nk-block -->

                    <div class="nk-block">
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="align-center flex-wrap flex-md-nowrap g-4">
                                    <div class="nk-block-image w-120px flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 118">
                                            <path
                                                d="M8.916,94.745C-.318,79.153-2.164,58.569,2.382,40.578,7.155,21.69,19.045,9.451,35.162,4.32,46.609.676,58.716.331,70.456,1.845,84.683,3.68,99.57,8.694,108.892,21.408c10.03,13.679,12.071,34.71,10.747,52.054-1.173,15.359-7.441,27.489-19.231,34.494-10.689,6.351-22.92,8.733-34.715,10.331-16.181,2.192-34.195-.336-47.6-12.281A47.243,47.243,0,0,1,8.916,94.745Z"
                                                transform="translate(0 -1)" fill="#f6faff"></path>
                                            <rect x="18" y="32" width="84" height="50" rx="4" ry="4" fill="#fff"></rect>
                                            <rect x="26" y="44" width="20" height="12" rx="1" ry="1"
                                                  fill="#e5effe"></rect>
                                            <rect x="50" y="44" width="20" height="12" rx="1" ry="1"
                                                  fill="#e5effe"></rect>
                                            <rect x="74" y="44" width="20" height="12" rx="1" ry="1"
                                                  fill="#e5effe"></rect>
                                            <rect x="38" y="60" width="20" height="12" rx="1" ry="1"
                                                  fill="#e5effe"></rect>
                                            <rect x="62" y="60" width="20" height="12" rx="1" ry="1"
                                                  fill="#e5effe"></rect>
                                            <path
                                                d="M98,32H22a5.006,5.006,0,0,0-5,5V79a5.006,5.006,0,0,0,5,5H52v8H45a2,2,0,0,0-2,2v4a2,2,0,0,0,2,2H73a2,2,0,0,0,2-2V94a2,2,0,0,0-2-2H66V84H98a5.006,5.006,0,0,0,5-5V37A5.006,5.006,0,0,0,98,32ZM73,94v4H45V94Zm-9-2H54V84H64Zm37-13a3,3,0,0,1-3,3H22a3,3,0,0,1-3-3V37a3,3,0,0,1,3-3H98a3,3,0,0,1,3,3Z"
                                                transform="translate(0 -1)" fill="#798bff"></path>
                                            <path
                                                d="M61.444,41H40.111L33,48.143V19.7A3.632,3.632,0,0,1,36.556,16H61.444A3.632,3.632,0,0,1,65,19.7V37.3A3.632,3.632,0,0,1,61.444,41Z"
                                                transform="translate(0 -1)" fill="#6576ff"></path>
                                            <path
                                                d="M61.444,41H40.111L33,48.143V19.7A3.632,3.632,0,0,1,36.556,16H61.444A3.632,3.632,0,0,1,65,19.7V37.3A3.632,3.632,0,0,1,61.444,41Z"
                                                transform="translate(0 -1)" fill="none" stroke="#6576ff"
                                                stroke-miterlimit="10" stroke-width="2"></path>
                                            <line x1="40" y1="22" x2="57" y2="22" fill="none" stroke="#fffffe"
                                                  stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2"></line>
                                            <line x1="40" y1="27" x2="57" y2="27" fill="none" stroke="#fffffe"
                                                  stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2"></line>
                                            <line x1="40" y1="32" x2="50" y2="32" fill="none" stroke="#fffffe"
                                                  stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2"></line>
                                            <line x1="30.5" y1="87.5" x2="30.5" y2="91.5" fill="none" stroke="#9cabff"
                                                  stroke-linecap="round" stroke-linejoin="round"></line>
                                            <line x1="28.5" y1="89.5" x2="32.5" y2="89.5" fill="none" stroke="#9cabff"
                                                  stroke-linecap="round" stroke-linejoin="round"></line>
                                            <line x1="79.5" y1="22.5" x2="79.5" y2="26.5" fill="none" stroke="#9cabff"
                                                  stroke-linecap="round" stroke-linejoin="round"></line>
                                            <line x1="77.5" y1="24.5" x2="81.5" y2="24.5" fill="none" stroke="#9cabff"
                                                  stroke-linecap="round" stroke-linejoin="round"></line>
                                            <circle cx="90.5" cy="97.5" r="3" fill="none" stroke="#9cabff"
                                                    stroke-miterlimit="10"></circle>
                                            <circle cx="24" cy="23" r="2.5" fill="none" stroke="#9cabff"
                                                    stroke-miterlimit="10"></circle>
                                        </svg>
                                    </div>
                                    <div class="nk-block-content">
                                        <div class="nk-block-content-head px-lg-4"><h5>We’re here to help you!</h5>
                                            <p class="text-soft">Ask a question or file a support ticket, manage
                                                request, report an issues. Our team support team will get back to you by
                                                email and/or call.</p></div>
                                    </div>
                                    <div class="nk-block-content flex-shrink-0">
                                        <a href="{{ route('tenant.support-tickets.create') }}" class="btn btn-lg btn-outline-primary">
                                            Get Support Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
