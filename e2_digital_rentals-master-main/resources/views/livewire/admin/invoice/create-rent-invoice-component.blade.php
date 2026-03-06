<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">{{ __('Create Rent Invoice') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form wire:submit="submit">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Property') }} <span class="text-danger">*</span></label>
                            <select wire:model.live="property_id" class="form-control">
                                <option value="">{{ __('Select Property') }}</option>
                                @foreach($properties as $property)
                                    <option value="{{ $property->id }}">{{ $property->name }}</option>
                                @endforeach
                            </select>
                            @error('property_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('House/Unit') }} <span class="text-danger">*</span></label>
                            <select wire:model.live="house_id" class="form-control" @if(!$property_id) disabled @endif>
                                <option value="">{{ __('Select House') }}</option>
                                @foreach($houses as $house)
                                    <option value="{{ $house->id }}">{{ $house->name }}</option>
                                @endforeach
                            </select>
                            @error('house_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Tenant') }} <span class="text-danger">*</span></label>
                            <select wire:model="tenant_id" class="form-control" @if(!$house_id) disabled @endif>
                                <option value="">{{ __('Select Tenant') }}</option>
                                @foreach($tenants as $tenant)
                                    <option value="{{ $tenant->id }}" @if($tenant_id == $tenant->id) selected @endif>{{ $tenant->name }}</option>
                                @endforeach
                            </select>
                            @error('tenant_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Invoice Date') }} <span class="text-danger">*</span></label>
                            <input type="date" wire:model="invoice_date" class="form-control">
                            @error('invoice_date') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Rent Amount') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">{{ setting('currency_symbol') }}</span>
                                <input type="number" wire:model.live="amount" step="0.01" class="form-control" placeholder="0.00">
                            </div>
                            @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">{{ __('Bills Amount') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ setting('currency_symbol') }}</span>
                                <input type="number" wire:model.live="bills_amount" step="0.01" class="form-control" placeholder="0.00">
                            </div>
                            @error('bills_amount') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">{{ __('Total Amount') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">{{ setting('currency_symbol') }}</span>
                        <input type="text" class="form-control" readonly value="{{ number_format((floatval($amount ?? 0) + floatval($bills_amount ?? 0)), 2) }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" wire:click="resetForm">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <span wire:loading.remove>{{ __('Create Invoice') }}</span>
                        <span wire:loading>{{ __('Creating...') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
