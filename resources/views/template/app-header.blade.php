<div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: false, lg: true}" data-kt-sticky-name="app-header-sticky" data-kt-sticky-offset="{default: false, lg: '300px'}">
    <div class="app-container container d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
        <div class="d-flex align-items-center d-lg-none ms-n2 me-2" title="Show sidebar menu">
            <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                <i class="ki-outline ki-abstract-14 fs-2"></i>
            </div>
        </div>
        <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0 me-lg-13">
            <a href="#">
                <img alt="Logo" src="{{ asset('assets/media/task-logo-orange.png') }}" class="h-25px" />
            </a>
        </div>
        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
            <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                <div class="menu menu-rounded menu-active-bg menu-state-primary menu-column menu-lg-row menu-title-gray-700 menu-icon-gray-500 menu-arrow-gray-500 menu-bullet-gray-500 my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
                    <div data-kt-menu-placement="bottom-start" class="menu-item @if(url()->current() === route('task-manager') || str_contains(url()->current(), '/task')) here show menu-here-bg @endif me-0 me-lg-2">
                        <span class="menu-link">
                            <a href="{{ route('task-manager') }}">
                                <span class="menu-title">Task Manager</span>
                                <span class="menu-arrow d-lg-none"></span>
                            </a>
                        </span>
                    </div>
                    <div data-kt-menu-placement="bottom-start" class="menu-item @if(str_contains(url()->current(), '/project')) here show menu-here-bg @endif me-0 me-lg-2">
                        <span class="menu-link">
                            <a href="{{ route('project.index') }}">
                                <span class="menu-title">Project List</span>
                                <span class="menu-arrow d-lg-none"></span>
                            </a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
