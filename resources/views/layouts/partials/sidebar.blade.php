<aside class="sidebar tw-relative tw-top-0 tw-h-full tw-w-80 
tw-bg-[#0F172A] tw-shadow-xl tw-flex tw-flex-col 
tw-transition-all tw-duration-300 tw-z-50
tw-border-r tw-border-white/[0.03]">

    <!-- Header -->
    <div class="tw-p-5 tw-border-b tw-border-white/[0.03] tw-flex tw-justify-center">
        <img src="{{ asset('img/image.png') }}" 
             class="tw-h-12 tw-object-contain">
    </div>

    <!-- Menu -->
    <div class="sidebar-scroll tw-flex-1 tw-px-3 tw-py-2">
        {!! Menu::render('admin-sidebar-menu', 'adminltecustom') !!}
    </div>

    <!-- Footer -->
    <div class="tw-py-3 tw-flex tw-justify-center tw-border-t tw-border-white/[0.03]">
        <div class="tw-w-1.5 tw-h-1.5 tw-bg-green-500 tw-rounded-full"></div>
    </div>

</aside>

<style>


@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

/* ── Variables ─────────────────────────────────────────────── */
/* =========================================
   SIDEBAR CLEAN VERSION
========================================= */

:root {
    --sb-width: 130px;
}

/* SIDEBAR */

@media (max-width: 1024px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        transform: translateX(-100%);
        z-index: 999;
    }

    .sidebar.is-open {
        transform: translateX(0);
    }
}

@media (max-width: 1024px) {

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 240px !important; 
        height: 100vh;
        background: white; 
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 9999;
    }

    .sidebar.is-open {
        transform: translateX(0);
    }

    
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        z-index: 9998;
        display: none;
    }

    .sidebar-overlay.active {
        display: block;
    }
}
.sidebar.is-open {
    transform: translateX(0);
}
.sidebar {
    width: var(--sb-width) !important;
    display: flex;
    flex-direction: column;
}

/* MENU SCROLL */
.sidebar-scroll {
    flex: 1;
    overflow-y: auto;
    min-height: 0;
}

.sidebar-scroll::-webkit-scrollbar {
    width: 3px;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(251, 158, 5, 0.4);
    border-radius: 10px;
}


html, body {
    height: auto;
}

.wrapper, .content-wrapper {
    overflow: visible !important;
}
/* =========================================
   BIGGER ICON + TEXT STRONG COLOR
========================================= */


.sidebar-link {
    min-height: 78px !important; /* كان 64 */
    padding: 12px 6px !important;
}

/* ICON BOX */
.sidebar-icon {
    width: 48px !important;
    height: 48px !important;
}

/* ICON */
.sidebar-icon svg,
.sidebar-icon i {
    width: 34px !important;
    height: 34px !important;
    font-size: 30px !important;
    color: #111827 !important; /* noir propre */
}

/* TEXT */
.sidebar-label {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0f172a !important; /* noir/gris très foncé */
}

/* HOVER */
.sidebar-link:hover .sidebar-label {
    color: #1f2937 !important;
}

/* =========================================
   ACTIVE = ORANGE STYLE (NO WHITE)
========================================= */

/* BACKGROUND */
.sidebar-item--active > .sidebar-link {
    background: rgba(251, 158, 5, 0.12) !important;
    box-shadow: none !important;
}

/* TEXT */
.sidebar-item--active .sidebar-label {
    color: #FB9E05 !important;
    font-weight: 700;
}

/* ICON */
.sidebar-item--active .sidebar-icon svg,
.sidebar-item--active .sidebar-icon i {
    color: #FB9E05 !important;
    filter: drop-shadow(0 0 4px rgba(251, 158, 5, 0.4));
}

/* LINE (bar gauche) */
.sidebar-item--active > .sidebar-link::before {
    background: #FB9E05;
    box-shadow: 0 0 8px rgba(251, 158, 5, 0.6);
}

/* HOVER يبقى متناسق */
.sidebar-link:hover .sidebar-label {
    color: #FB9E05;
}

.sidebar-link:hover .sidebar-icon svg,
.sidebar-link:hover .sidebar-icon i {
    color: #FB9E05;
}
/* =========================================
   SIDEBAR SCROLLBAR PRO STYLE
========================================= */

:root {
    --sb-width: 130px;
}

/* SIDEBAR */
.sidebar {
    width: var(--sb-width) !important;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

/* MENU SCROLL */
.sidebar-scroll {
    flex: 1;
    overflow-y: scroll !important; 
    min-height: 0;
    scrollbar-gutter: stable;
}

/* =========================================
   SCROLL STYLE (VISIBLE)
========================================= */

/* Chrome / Edge */
.sidebar-scroll::-webkit-scrollbar {
    width: 6px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: #FB9E05;
    border-radius: 10px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: #ffb84d;
}

/* Firefox */
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: #FB9E05 rgba(255,255,255,0.05);
}
</style>