@inject('request', 'Illuminate\Http\Request')
<!-- Main Header -->

<div class="tw-transition-all tw-duration-500 tw-border-b tw-shrink-0 lg:tw-h-15 no-print"
    style="background: linear-gradient(135deg, #e8e8e8 0%, #d0d0d0 60%, #b8b8b8 100%); border-bottom-color: rgba(180,180,180,0.3);">
    <div class="tw-px-5 tw-py-3">
        <div class="tw-flex tw-items-start tw-justify-between tw-gap-6 lg:tw-items-center">

            <div class="tw-flex tw-items-center tw-gap-3">

                <!-- 📱 MOBILE BUTTON -->
                <button id="openSidebar" type="button"
                    class="sidebar-btn xl:tw-w-20 lg:tw-hidden tw-inline-flex tw-items-center tw-justify-center tw-p-1.5 tw-rounded-lg tw-ring-1 tw-ring-black/10">
                    
                    <span class="tw-sr-only">Sidebar Menu</span>
                    
                    <svg class="tw-size-5" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- 💻 DESKTOP BUTTON -->
                <button id="toggleSidebar" type="button"
                    class="sidebar-btn tw-hidden lg:tw-inline-flex tw-items-center tw-justify-center tw-p-1.5 tw-rounded-lg tw-ring-1 tw-ring-black/10">

                    <span class="tw-sr-only">Collapse Sidebar</span>

                    <svg class="tw-size-5" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M15 4v16"/>
                        <path d="M10 10l-2 2l2 2"/>
                    </svg>
                </button>

                <span style="
    font-size: 1rem;
    letter-spacing: 0.22em;
    font-weight: 800;
    text-transform: uppercase;
    color: #111827;
    font-family: 'Inter', sans-serif;
">
    SYN<span style="color:#4b5563;">SYSTEM</span>
    <span style="
        font-weight: 900;
        background: linear-gradient(135deg, #FB9E05, #d4840a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    ">PRO</span>
</span>

            </div>

            {{-- Showing active package for SaaS Superadmin --}}
            @if(Module::has('Superadmin'))
                @includeIf('superadmin::layouts.partials.active_subscription')
            @endif

            {{-- When using superadmin, this button is used to switch users --}}
            @if(!empty(session('previous_user_id')) && !empty(session('previous_username')))
                <a href="{{route('sign-in-as-user', session('previous_user_id'))}}"
                    class="btn btn-flat btn-danger m-8 btn-sm mt-10">
                    <i class="fas fa-undo"></i>
                    @lang('lang_v1.back_to_username', ['username' => session('previous_username')])
                </a>
            @endif

            <div class="tw-flex tw-flex-wrap tw-items-center tw-justify-end tw-gap-3">

                @if (Module::has('Essentials'))
                    @includeIf('essentials::layouts.partials.header_part')
                @endif

                {{-- Dropdown + --}}
                <details class="tw-dw-dropdown tw-relative tw-inline-block tw-text-left">
                    <summary
                        class="tw-inline-flex tw-transition-all tw-ring-1 tw-ring-black/10 tw-cursor-pointer tw-duration-200 tw-py-1.5 tw-px-3 tw-rounded-lg tw-items-center tw-justify-center tw-text-sm tw-font-medium tw-gap-1"
                        style="color:#444444; background-color:rgba(0,0,0,0.10);"
                        onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                        onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                        <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M9 12h6" />
                            <path d="M12 9v6" />
                        </svg>
                    </summary>
                    <ul class="tw-w-48 tw-absolute tw-left-0 tw-z-10 tw-mt-2 tw-origin-top-right tw-bg-white tw-rounded-lg tw-shadow-lg tw-ring-1 tw-ring-gray-200"
                        role="menu" tabindex="-1">
                        <div class="tw-p-2" role="none">
                            <a href="{{ route('calendar') }}"
                                class="tw-flex tw-items-center tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-text-gray-600 tw-transition-all tw-duration-200 tw-rounded-lg hover:tw-text-gray-900 hover:tw-bg-gray-100"
                                role="menuitem" tabindex="-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <rect x="4" y="5" width="16" height="16" rx="2" />
                                    <line x1="16" y1="3" x2="16" y2="7" />
                                    <line x1="8" y1="3" x2="8" y2="7" />
                                    <line x1="4" y1="11" x2="20" y2="11" />
                                    <line x1="11" y1="15" x2="12" y2="15" />
                                    <line x1="12" y1="15" x2="12" y2="18" />
                                </svg>
                                @lang('lang_v1.calendar')
                            </a>
                            @if (Module::has('Essentials'))
                                <a href="#"
                                    data-href="{{ action([\Modules\Essentials\Http\Controllers\ToDoController::class, 'create']) }}"
                                    data-container="#task_modal"
                                    class="btn-modal tw-flex tw-items-center tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-text-gray-600 tw-transition-all tw-duration-200 tw-rounded-lg hover:tw-text-gray-900 hover:tw-bg-gray-100"
                                    role="menuitem" tabindex="-1">
                                    <svg aria-hidden="true" class="tw-w-5 tw-h-5" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12l2 2l4 -4" />
                                    </svg>
                                    @lang('essentials::lang.add_to_do')
                                </a>
                            @endif
                            @if (auth()->user()->hasRole('Admin#' . auth()->user()->business_id))
                                <a href="#" id="start_tour"
                                    class="tw-flex tw-items-center tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-text-gray-600 tw-transition-all tw-duration-200 tw-rounded-lg hover:tw-text-gray-900 hover:tw-bg-gray-100"
                                    role="menuitem" tabindex="-1">
                                    <svg aria-hidden="true" class="tw-w-5 tw-h-5" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M12 17l0 .01" />
                                        <path d="M12 13.5a1.5 1.5 0 0 1 1 -1.5a2.6 2.6 0 1 0 -3 -4" />
                                    </svg>
                                    @lang('lang_v1.application_tour')
                                </a>
                            @endif
                        </div>
                    </ul>
                </details>

                {{-- Calculator --}}
                <button id="btnCalculator"
                    title="@lang('lang_v1.calculator')"
                    data-content='@include("layouts.partials.calculator")'
                    type="button" data-trigger="click" data-html="true" data-placement="bottom"
                    class="tw-hidden md:tw-inline-flex tw-items-center tw-justify-center tw-text-sm tw-font-medium tw-transition-all tw-duration-200 tw-p-1.5 tw-rounded-lg tw-ring-1 tw-ring-black/10"
                    style="color:#444444; background-color:rgba(0,0,0,0.10);"
                    onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                    onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                    <span class="tw-sr-only">Calculator</span>
                    <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 3m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                        <path d="M8 7m0 1a1 1 0 0 1 1 -1h6a1 1 0 0 1 1 1v1a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1 -1z" />
                        <path d="M8 14l0 .01" />
                        <path d="M12 14l0 .01" />
                        <path d="M16 14l0 .01" />
                        <path d="M8 17l0 .01" />
                        <path d="M12 17l0 .01" />
                        <path d="M16 17l0 .01" />
                    </svg>
                </button>

                {{-- POS --}}
                @if (in_array('pos_sale', $enabled_modules))
                    @can('sell.create')
                        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}"
                            class="sm:tw-inline-flex tw-transition-all tw-duration-200 tw-gap-2 tw-py-1.5 tw-px-3 tw-rounded-lg tw-items-center tw-justify-center tw-text-sm tw-font-medium tw-ring-1 tw-ring-black/10"
                            style="color:#444444; background-color:rgba(0,0,0,0.10);"
                            onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                            onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                            <svg aria-hidden="true" class="tw-size-5 tw-hidden md:tw-block" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                <path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                <path d="M14 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                            </svg>
                            @lang('sale.pos_sale')
                        </a>
                    @endcan
                @endif

                @if (Module::has('Repair'))
                    @includeIf('repair::layouts.partials.header')
                @endif

                {{-- Today's Profit --}}
                @can('profit_loss_report.view')
                    <button type="button" id="view_todays_profit"
                        title="{{ __('home.todays_profit') }}"
                        data-toggle="tooltip" data-placement="bottom"
                        class="tw-hidden sm:tw-inline-flex tw-items-center tw-ring-1 tw-ring-black/10 tw-justify-center tw-text-sm tw-font-medium tw-transition-all tw-duration-200 tw-p-1.5 tw-rounded-lg"
                        style="color:#444444; background-color:rgba(0,0,0,0.10);"
                        onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                        onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                        <span class="tw-sr-only">Today's Profit</span>
                        <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                            <path d="M3 6m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                            <path d="M18 12l.01 0" />
                            <path d="M6 12l.01 0" />
                        </svg>
                    </button>
                @endcan

                {{-- Date --}}
                <button type="button"
                    class="tw-hidden lg:tw-inline-flex tw-transition-all tw-ring-1 tw-ring-black/10 tw-duration-200 tw-py-1.5 tw-px-3 tw-rounded-lg tw-items-center tw-justify-center tw-text-sm tw-font-medium tw-font-mono"
                    style="color:#444444; background-color:rgba(0,0,0,0.10);"
                    onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                    onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                    {{ @format_date('now') }}
                </button>

                {{-- Notifications --}}
                @include('layouts.partials.header-notifications')

                {{-- User dropdown --}}
                <details class="tw-dw-dropdown tw-relative tw-inline-block tw-text-left">
                    <summary data-toggle="popover"
                        class="tw-dw-m-1 tw-inline-flex tw-transition-all tw-ring-1 tw-ring-black/10 tw-cursor-pointer tw-duration-200 tw-py-1.5 tw-px-3 tw-rounded-lg tw-items-center tw-justify-center tw-text-sm tw-font-medium tw-gap-1"
                        style="color:#444444; background-color:rgba(0,0,0,0.10);"
                        onmouseover="this.style.backgroundColor='rgba(0,0,0,0.20)'"
                        onmouseout="this.style.backgroundColor='rgba(0,0,0,0.10)'">
                        <span class="tw-hidden md:tw-block">{{ Auth::User()->first_name }} {{ Auth::User()->last_name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="tw-size-5">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                            <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                            <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                        </svg>
                    </summary>
                    <ul class="tw-p-2 tw-w-48 tw-absolute tw-right-0 tw-z-10 tw-mt-2 tw-origin-top-right tw-bg-white tw-rounded-lg tw-shadow-lg tw-ring-1 tw-ring-gray-200"
                        role="menu" tabindex="-1">
                        <div class="tw-px-4 tw-pt-3 tw-pb-1" role="none">
                            <p class="tw-text-sm" role="none">@lang('lang_v1.signed_in_as')</p>
                            <p class="tw-text-sm tw-font-medium tw-text-gray-900 tw-truncate" role="none">
                                {{ Auth::User()->first_name }} {{ Auth::User()->last_name }}
                            </p>
                        </div>
                        <li>
                            <a href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}"
                                class="tw-flex tw-items-center tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-text-gray-600 tw-transition-all tw-duration-200 tw-rounded-lg hover:tw-text-gray-900 hover:tw-bg-gray-100"
                                role="menuitem" tabindex="-1">
                                <svg aria-hidden="true" class="tw-w-5 tw-h-5" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                    <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                                </svg>
                                @lang('lang_v1.profile')
                            </a>
                        </li>
                        <li>
                            <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}"
                                class="tw-flex tw-items-center tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-text-gray-600 tw-transition-all tw-duration-200 tw-rounded-lg hover:tw-text-gray-900 hover:tw-bg-gray-100"
                                role="menuitem" tabindex="-1">
                                <svg aria-hidden="true" class="tw-w-5 tw-h-5" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                    <path d="M9 12h12l-3 -3" />
                                    <path d="M18 15l3 -3" />
                                </svg>
                                @lang('lang_v1.sign_out')
                            </a>
                        </li>
                    </ul>
                </details>

            </div>
        </div>
    </div>
</div>
<style>
    /* buttons style */
.sidebar-btn {
    color: #444;
    background-color: rgba(0,0,0,0.10);
    transition: all 0.2s ease;
}

.sidebar-btn:hover {
    background-color: rgba(0,0,0,0.20);
    transform: scale(1.05);
}

/* sidebar animation */
aside.sidebar {
    transition: all 0.3s ease;
}

/* mobile */
@media (max-width: 768px) {
    aside.sidebar {
        transform: translateX(-100%);
    }

    aside.sidebar.is-open {
        transform: translateX(0);
    }
}

/* collapse desktop */
aside.sidebar.collapsed {
    width: 80px !important;
}

aside.sidebar.collapsed .sidebar-label {
    display: none;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const openBtn = document.getElementById("openSidebar");
    const toggleBtn = document.getElementById("toggleSidebar");
    const sidebar = document.querySelector(".sidebar");

    if (!sidebar) {
        console.error("❌ Sidebar not found");
        return;
    }

    // 📱 Mobile
    openBtn?.addEventListener("click", () => {
        sidebar.classList.toggle("is-open");
    });

    // 💻 Desktop
    toggleBtn?.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
    });

    // 🔥 Close on outside click
    document.addEventListener("click", function (e) {
        if (
            sidebar.classList.contains("is-open") &&
            !sidebar.contains(e.target) &&
            !openBtn?.contains(e.target)
        ) {
            sidebar.classList.remove("is-open");
        }
    });

    // 📂 Submenu (mobile fix)
    document.querySelectorAll(".has-submenu").forEach(item => {
        item.addEventListener("click", function () {
            this.classList.toggle("open");
        });
    });

});
</script>