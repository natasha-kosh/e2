<div class="card-inner card-inner-lg">
    <div class="nk-block-head nk-block-head-lg">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h5 class="nk-block-title">{{ __('SMS Gateway Settings')}}</h5>
                <span>{{ __('Set credentials for different SMS gateways supported by the system.')}}</span>
            </div>
            <div class="nk-block-head-content align-self-start d-lg-none">
                <a href="#" class="toggle btn btn-icon btn-trigger mt-n1" data-target="userAside">
                    <em class="icon ni ni-menu-alt-r"></em>
                </a>
            </div>
        </div>
    </div>

    <div class="nk-block">
        <div class="gy-3 form-settings">


            <!-- Default Gateway Selection -->
            <div class="nk-block-head">
                <div class="nk-block-head-content">
                    <h6 class="title">{{ __('Default SMS Gateway')}}</h6>
                    <p>{{ __('Select the default SMS gateway for your application.')}}</p>
                </div>
            </div>

            <div class="row g-3 align-center mb-5">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label">{{ __('Default Gateway')}}</label>
                        <span class="form-note">{{ __('Choose which gateway to use by default.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <ul class="custom-control-group">
                            <li>
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="default_gateway"
                                           id="gateway-none" value="none" wire:model="default_gateway">
                                    <label class="custom-control-label" for="gateway-none">{{ __('None')}}</label>
                                </div>
                            </li>
                            <li>
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="default_gateway"
                                           id="gateway-africastalking" value="africastalking"
                                           wire:model="default_gateway">
                                    <label class="custom-control-label"
                                           for="gateway-africastalking">{{ __('Africastalking')}}</label>
                                </div>
                            </li>
                            <li>
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="default_gateway"
                                           id="gateway-vonage" value="vonage" wire:model="default_gateway">
                                    <label class="custom-control-label" for="gateway-vonage">{{ __('Vonage')}}</label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <!-- Africastalking Section -->
            <div class="nk-block-head">
                <div class="nk-block-head-content">
                    <h6 class="title">{{ __('Africastalking Configuration')}}</h6>
                    <p>{{ __('Set up your Africastalking SMS gateway credentials.')}}</p>
                </div>
            </div>

            <div class="row g-3 align-center border-bottom">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="africastalking-username">{{ __('Username')}}</label>
                        <span class="form-note">{{ __('Enter your Africastalking username.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="africastalking-username"
                                   wire:model="africastalking_username">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center border-bottom">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="africastalking-api-key">{{ __('API Key')}}</label>
                        <span class="form-note">{{ __('Your Africastalking API key.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap" x-data="{ show: false }">
                            <div class="form-control-wrap position-relative">
                                <input :type="show ? 'text' : 'password'"
                                       class="form-control"
                                       id="africastalking-api-key"
                                       wire:model="africastalking_api_key">
                                <a href="#"
                                   class="form-icon password-switch position-absolute end-0 top-0 p-2"
                                   :class="{ 'is-hidden': show }"
                                   @click.prevent="show = !show">
                                    <em class="icon ni" :class="show ? 'ni-eye-off' : 'ni-eye'"></em>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center ">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="africastalking-from">{{ __('From')}}</label>
                        <span class="form-note">{{ __('Sender ID for Africastalking.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="africastalking-from"
                                   wire:model="africastalking_from">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vonage Section -->
            <div class="nk-block-head mt-5">
                <div class="nk-block-head-content">
                    <h6 class="title">{{ __('Vonage Configuration')}}</h6>
                    <p>{{ __('Set up your Vonage SMS gateway credentials.')}}</p>
                </div>
            </div>

            <div class="row g-3 align-center border-bottom">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="vonage-api-key">{{ __('API Key')}}</label>
                        <span class="form-note">{{ __('Enter your Vonage API key.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="vonage-api-key"
                                   wire:model="vonage_api_key">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center border-bottom ">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="vonage-api-secret">{{ __('API Secret')}}</label>
                        <span class="form-note">{{ __('Your Vonage API secret.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap" x-data="{ show: false }">
                            <div class="form-control-wrap position-relative">
                                <input :type="show ? 'text' : 'password'"
                                       class="form-control"
                                       id="vonage-api-secret"
                                       wire:model="vonage_api_secret">
                                <a href="#"
                                   class="form-icon password-switch position-absolute end-0 top-0 p-2"
                                   :class="{ 'is-hidden': show }"
                                   @click.prevent="show = !show">
                                    <em class="icon ni" :class="show ? 'ni-eye-off' : 'ni-eye'"></em>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 align-center ">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label class="form-label" for="vonage-from">{{ __('From')}}</label>
                        <span class="form-note">{{ __('Sender ID for Vonage.')}}</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-group">
                        <div class="form-control-wrap">
                            <input type="text" class="form-control" id="vonage-from"
                                   wire:model="vonage_from">
                        </div>
                    </div>
                </div>
            </div>

            @if($errors->any())

                <div class="alert alert-danger mt-2 mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            @endif

            @if(session()->has('success'))

                <div class="alert alert-success alert-icon alert-dismissible">
                    <em class="icon ni ni-check-circle"></em>
                    <strong>{{ session('success') }}</strong>
                    <button class="close" data-bs-dismiss="alert"></button>
                </div>

            @endif

            <!-- Submit Button -->
            <div class="row g-3 mt-4">
                <div class="col-lg-7 offset-lg-5">
                    <div class="form-group">
                        <x-button class="btn btn-primary" type="button" loading="{{__('Saving ...')}}"
                                  wire:click="saveSettings">
                            {{__('Update Settings')}}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
