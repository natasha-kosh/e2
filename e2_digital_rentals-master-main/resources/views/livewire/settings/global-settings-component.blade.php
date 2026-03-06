<div class="card-inner card-inner-lg">
    <div class="nk-block-head nk-block-head-lg">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h5 class="nk-block-title">{{ __('General settings')}}</h5>
                <span>{{ __('These settings helps you modify application settings.')}}</span>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content align-self-start d-lg-none">
                <a href="#" class="toggle btn btn-icon btn-trigger mt-n1"
                   data-target="userAside"><em class="icon ni ni-menu-alt-r"></em></a>
            </div>
        </div>
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="gy-3 form-settings">
            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="site-name">{{ __('Company Name')}}</label>
                        <span class="form-note">{{ __('Specify the name of your company.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="site-name"
                                   wire:model="app_name">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="site-address">{{ __('Currency Name')}}</label>
                        <span class="form-note">{{ __('Name of your currency,e.g US Dollar')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="site-address"
                                   wire:model="currency_name">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="site-copyright">{{ __('Currency Symbol')}}</label>
                        <span
                            class="form-note">{{ __('Symbol of default currency,e.g $')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="site-copyright"
                                   wire:model="currency_symbol">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label">{{ __('Logo Light')}}</label>
                        <span class="form-note">{{ __('Upload your light logo (PNG recommended)')}}</span>
                        <span class="form-note text-primary">{{ __('Recommended size: 130 x 40 pixels')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            @if($logo_light_preview)
                                <div class="mb-2">
                                    <img src="{{ $logo_light_preview }}" alt="New Light Logo Preview"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @elseif(file_exists(public_path('assets/images/logo.png')))
                                <div class="mb-2">
                                    <img src="{{ asset('assets/images/logo.png') }}?v={{ Cache::get('logo_version', '1') }}" alt="Current Light Logo"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @endif
                            <div class="form-file">
                                <input type="file" class="form-file-input" wire:model="logo_light" accept="image/*">
                                <label class="form-file-label">{{ __('Choose light logo')}}</label>
                            </div>
                            @error('logo_light') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label">{{ __('Logo Light 2x')}}</label>
                        <span class="form-note">{{ __('Upload your high-resolution light logo')}}</span>
                        <span class="form-note text-primary">{{ __('Recommended size: 260 x 80 pixels')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            @if($logo_light_2x)
                                <div class="mb-2">
                                    <img src="{{ $logo_light_2x }}" alt="New Light Logo Preview"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @elseif(file_exists(public_path('assets/images/logo2x.png')))
                                <div class="mb-2">
                                    <img src="{{ asset('assets/images/logo2x.png') }}?v={{ Cache::get('logo_version', '1') }}" alt="Current Light Logo 2x"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @endif
                            <div class="form-file">
                                <input type="file" class="form-file-input" wire:model="logo_light_2x" accept="image/*">
                                <label class="form-file-label">{{ __('Choose light logo 2x')}}</label>
                            </div>
                            @error('logo_light_2x') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label">{{ __('Logo Dark')}}</label>
                        <span class="form-note">{{ __('Upload your dark logo')}}</span>
                        <span class="form-note text-primary">{{ __('Recommended size: 130 x 40 pixels')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            @if($logo_dark_preview)
                                <div class="mb-2">
                                    <img src="{{ $logo_dark_preview }}" alt="New Light Logo Preview"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @elseif(file_exists(public_path('assets/images/logo-dark.png')))
                                <div class="mb-2">
                                    <img src="{{ asset('assets/images/logo-dark.png') }}?v={{ Cache::get('logo_version', '1') }}" alt="Current Dark Logo"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @endif
                            <div class="form-file">
                                <input type="file" class="form-file-input" wire:model="logo_dark" accept="image/*">
                                <label class="form-file-label">{{ __('Choose dark logo')}}</label>
                            </div>
                            @error('logo_dark') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label">{{ __('Logo Dark 2x')}}</label>
                        <span class="form-note">{{ __('Upload your high-resolution dark logo')}}</span>
                        <span class="form-note text-primary">{{ __('Recommended size: 260 x 80 pixels')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            @if($logo_dark_2x_preview)
                                <div class="mb-2">
                                    <img src="{{ $logo_dark_2x_preview }}" alt="New Light Logo Preview"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @elseif(file_exists(public_path('assets/images/logo-dark2x.png')))
                                <div class="mb-2">
                                    <img src="{{ asset('assets/images/logo-dark2x.png') }}?v={{ Cache::get('logo_version', '1') }}" alt="Current Dark Logo 2x"
                                         style="max-height: 40px; border: 1px solid #e5e9f2; padding: 5px; border-radius: 4px;">
                                </div>
                            @endif
                            <div class="form-file">
                                <input type="file" class="form-file-input" wire:model="logo_dark_2x" accept="image/*">
                                <label class="form-file-label">{{ __('Choose dark logo 2x')}}</label>
                            </div>
                            @error('logo_dark_2x') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>


            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="form-group mt-2">

                        <x-button class="btn btn-primary" type="button" loading="{{__('Saving ...')}}" wire:click="submit">
                            {{__('Update Settings')}}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .nk-block-head -->
</div>
