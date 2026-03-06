@extends('layouts.main')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="content-page wide-md m-auto">
                        <div class="nk-block-head nk-block-head-lg wide-xs mx-auto">
                            <div class="nk-block-head-content text-center">
                                <h2 class="nk-block-title fw-normal">
                                    Manual Bulk Generate
                                </h2>
                                <div class="nk-block-des">
                                    <p class="lead">
                                        Generate bulk invoices which were due to be generated on the specified date.
                                        Past dates and future dates are still supported. Selecting the same date twice
                                        will not generate duplicate invoices.
                                    </p>
                                </div>
                            </div>
                        </div><!-- .nk-block-head -->
                        <livewire:admin.accounting.generate-bulk-invoices-component/>
                    </div><!-- .content-page -->
                </div>
            </div>
        </div>
    </div>
@endsection
