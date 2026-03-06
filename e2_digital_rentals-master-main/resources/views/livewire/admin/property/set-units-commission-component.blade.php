<div class="modal fade" tabindex="-1" id="modalSetCommission" wire:ignore.self>
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{__('Set Commission Rate')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body modal-body-lg">
                <div class="nk-modal">

                    <div class="nk-modal-text mt-4">
                        <div class="alert alert-info">
                            <p class="mb-0">
                                {{ __('You are setting commission for all units under:')}}
                                <strong>{{ $property?->name }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <label class="form-label" for="commission-rate">{{ __('Commission Rate (%)') }}</label>
                        <div class="form-control-wrap">
                            <input type="number"
                                   class="form-control"
                                   id="commission-rate"
                                   wire:model="commission"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   placeholder="Enter commission rate">
                            @error('commission')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-center align-items-center mt-5">
                        <a href="#" class="btn btn-lg btn-mw btn-light me-3"
                           data-bs-dismiss="modal">{{ __('Cancel')}}</a>
                        <button class="btn btn-lg btn-mw btn-primary"
                                wire:click="submit"
                                wire:loading.attr="disabled">
                            <span wire:loading.remove>{{ __('Save Commission')}}</span>
                            <span wire:loading>{{ __('Saving...')}}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    $wire.on('openModal', () => {
        $('#modalSetCommission').modal('show');
    });

    $wire.on('closeModal', () => {
        $('#modalSetCommission').modal('hide');
    });
</script>
@endscript
