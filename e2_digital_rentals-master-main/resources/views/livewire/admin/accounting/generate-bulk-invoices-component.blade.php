<div class="nk-block">
    <div class="card card-bordered">
        <div class="card-inner">
            <div id="invoiceForm">
                <div class="mb-4">
                    <label for="invoiceDate" class="form-label">Invoice Date</label>
                    <input
                        type="date"
                        wire:model="date"
                        class="form-control"
                        id="invoiceDate">

                    @error('date')
                    <span class="text-danger" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="text-center">

                    <x-button wire:click="generateInvoices" loading="{{__('Generating ...')}}" type="button"
                              class="btn btn-primary px-4 py-2">
                        Generate Invoice
                    </x-button>
                </div>

                @if(session('danger'))
                    <div class="alert alert-danger alert-icon alert-dismissible mt-3">
                        <em class="icon ni ni-cross-circle"></em>
                        <strong>{{ session('danger') }}</strong>
                        <button class="close" data-bs-dismiss="alert"></button>
                    </div>

                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-icon alert-dismissible mt-3">
                        <em class="icon ni ni-check-circle"></em>
                        <strong>{{ session('success') }}</strong>
                        <button class="close" data-bs-dismiss="alert"></button>
                    </div>
                @endif


            </div>

        </div>
    </div>
</div><!-- .nk-block -->
