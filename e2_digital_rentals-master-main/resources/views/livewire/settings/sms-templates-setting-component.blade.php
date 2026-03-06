<div class="card-inner card-inner-lg">
    <div class="nk-block-head nk-block-head-lg">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h5 class="nk-block-title">{{ __('SMS Notification Templates')}}</h5>
                <span>{{ __('Modify your SMS notification templates.')}}</span>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content align-self-start d-lg-none">
                <a href="#" class="toggle btn btn-icon btn-trigger mt-n1"
                   data-target="userAside"><em class="icon ni ni-menu-alt-r"></em></a>
            </div>
        </div>
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="row">
            <!-- Left Side - Template List -->
            <div class="col-md-4 col-lg-3">
                <div class="card card-bordered h-100">
                    <div class="card-header border-bottom">
                        <h5 class="mb-0">Notification Templates</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($this->notificationTemplates as $template)
                                <button
                                    class="list-group-item list-group-item-action {{ $selectedTemplate && $selectedTemplate->id === $template->id ? 'bg-primary text-white' : '' }}"
                                    wire:click="editTemplate('{{ $template->id }}')">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">{{ ucwords(str_replace('_', ' ', $template->type)) }}</h6>
                                    </div>
                                    <small class="text-muted">
                                        {{ Str::limit($template->description, 50) }}
                                    </small>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Side - Edit Form -->
            <div class="col-md-8 col-lg-9">
                @if($selectedTemplate)
                    <div class="card card-bordered h-100">
                        <div class="card-header border-bottom">
                            Edit
                            Template: {{ ucwords(str_replace('_', ' ', $selectedTemplate->type)) }}
                        </div>

                        <div class="card-body">
                            <div >
                                <!-- Available Placeholders -->
                                <div class="mb-4">
                                    <label class="form-label">Available Placeholders:</label>

                                    <div>
                                        @foreach($selectedTemplate->placeholders as $placeholder)
                                            <span class="badge rounded-pill bg-outline-secondary me-2 mb-2">
                                        {{{ $placeholder }}}
                                    </span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Template Content -->
                                <div class="mb-4">
                                    <label class="form-label">Message Template</label>
                                    <textarea
                                        class="form-control"
                                        wire:model="content"
                                        rows="6"
                                        placeholder="Enter your message template using the placeholders above...">

                                </textarea>
                                    @error('content')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    @if(session()->has('success'))
                                        <div class="alert alert-success py-2 px-3 mb-3">
                                            Template saved successfully!
                                        </div>
                                    @endif
                                </div>


                                <div class="d-flex justify-content-between">
{{--                                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">--}}
{{--                                <span wire:loading wire:target="saveTemplate">--}}
{{--                                    <span class="spinner-border spinner-border-sm me-1" role="status"></span>--}}
{{--                                </span>--}}
{{--                                        Save Changes--}}
{{--                                    </button>--}}



                                    <x-button loading="{{__('Updating...')}}" wire:click="saveTemplate" class="btn btn-primary" type="button">
                                        {{ __('Save Changes')}}
                                    </x-button>


                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card card-bordered h-100">
                        <div class="card-inner">
                            <p class="card-text">
                                Select a template from the left to edit
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

