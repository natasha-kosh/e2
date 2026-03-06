<div class="nk-sidebar nk-sidebar-fixed {{ setting('sidebar_color_style')}}" data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-menu-trigger">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em
                    class="icon ni ni-arrow-left"></em></a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em
                    class="icon ni ni-menu"></em></a>
        </div>
        <div class="nk-sidebar-brand">
            <a href="{{ route('caretaker.home') }}" class="logo-link nk-sidebar-logo">
                <img class="logo-light logo-img"
                     src="{{ asset('assets/images/logo.png')}}?v={{ Cache::get('logo_version', '1') }}"
                     srcset="{{ asset('assets/images/logo2x.png')}}?v={{ Cache::get('logo_version', '1') }} 2x"
                     alt="logo">
                <img class="logo-dark logo-img"
                     src="{{ asset('assets/images/logo-dark.png')}}?v={{ Cache::get('logo_version', '1') }}"
                     srcset="{{ asset('assets/images/logo-dark2x.png')}}?v={{ Cache::get('logo_version', '1') }} 2x"
                     alt="logo-dark">
            </a>
        </div>
    </div><!-- .nk-sidebar-element -->
    <div class="nk-sidebar-element nk-sidebar-body">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">


                    <li class="nk-menu-item {{ active('caretaker.home') }}">
                        <a href="{{ route('caretaker.home') }}" class="nk-menu-link" data-bs-original-title=""
                           title="">
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard"></em></span>
                            <span class="nk-menu-text">{{ __('Dashboard')}}</span>
                        </a>
                    </li>

                    <li class="nk-menu-item {{ active(['caretaker.properties.*']) }}">
                        <a href="{{ route('caretaker.properties.index') }}" class="nk-menu-link"
                           data-bs-original-title=""
                           title="">
                            <span class="nk-menu-icon"><em class="icon ni ni-home"></em></span>
                            <span class="nk-menu-text">{{ __('My Properties')}}</span>
                        </a>
                    </li>

                    <li class="nk-menu-item {{ active(['caretaker.houses.*']) }}">
                        <a href="{{ route('caretaker.houses.index') }}" class="nk-menu-link" data-bs-original-title=""
                           title="">
                            <span class="nk-menu-icon"><em class="icon ni ni-grid-c"></em></span>
                            <span class="nk-menu-text">{{ __('My Houses')}}</span>
                        </a>
                    </li>


                    
                    <li class="nk-menu-item {{ active(['caretaker.invoices.water*']) }}">
                        <a href="{{ route('caretaker.water.index') }}" class="nk-menu-link" data-bs-original-title=""
                           title="">
                            <span class="nk-menu-icon"><em class="icon ni ni-tranx"></em></span>
                            <span class="nk-menu-text">Service Invoices</span>
                        </a>
                    </li>
                    

                    <li class="nk-menu-item {{ active('caretaker.water-readings.index') }}">
                        <a href="{{ route('caretaker.water-readings.index') }}"
                            class="nk-menu-link"
                            data-bs-original-title=""
                            title="">
                        <span class="nk-menu-icon">
                            <em class="icon ni ni-calendar-booking"></em>
                        </span>

                            <span class="nk-menu-text">{{ __('Water Readings')}}</span>
                        </a>
                    </li>


                </ul><!-- .nk-menu -->
            </div><!-- .nk-sidebar-menu -->
        </div><!-- .nk-sidebar-content -->
    </div><!-- .nk-sidebar-element -->
</div>
