{{--
=================================================================
settings-tabs.blade.php
=================================================================
Partial à inclure en haut de chaque vue de paramètres.
Usage : @include('layouts.partials.settings-tabs')

Chaque onglet est protégé par @can() — si l'utilisateur n'a
pas la permission, l'onglet est invisible dans le HTML.
L'onglet actif est détecté via request()->segment(1),
la même logique que dans AdminSidebarMenu.php.
=================================================================
--}}

<div class="page-tabs">

    {{-- 1. Paramètres d'entreprise --}}
    @can('business_settings.access')
        <a href="{{ action([\App\Http\Controllers\BusinessController::class, 'getBusinessSettings']) }}"
           class="page-tab {{ request()->segment(1) == 'business' ? 'page-tab--active' : '' }}">
            {{ __('business.business_settings') }}
        </a>
    @endcan

    {{-- 2. Sites commerciaux (Business Locations) --}}
    @can('business_settings.access')
        <a href="{{ action([\App\Http\Controllers\BusinessLocationController::class, 'index']) }}"
           class="page-tab {{ request()->segment(1) == 'business-location' ? 'page-tab--active' : '' }}">
            {{ __('business.business_locations') }}
        </a>
    @endcan

    {{-- 3. Paramètres de facture --}}
    @can('invoice_settings.access')
        <a href="{{ action([\App\Http\Controllers\InvoiceSchemeController::class, 'index']) }}"
           class="page-tab {{ in_array(request()->segment(1), ['invoice-schemes', 'invoice-layouts']) ? 'page-tab--active' : '' }}">
            {{ __('invoice.invoice_settings') }}
        </a>
    @endcan

    {{-- 4. Paramètres du code-barres --}}
    @can('barcode_settings.access')
        <a href="{{ action([\App\Http\Controllers\BarcodeController::class, 'index']) }}"
           class="page-tab {{ request()->segment(1) == 'barcodes' ? 'page-tab--active' : '' }}">
            {{ __('barcode.barcode_settings') }}
        </a>
    @endcan

    {{-- 5. Imprimantes de reçu --}}
    @can('access_printers')
        <a href="{{ action([\App\Http\Controllers\PrinterController::class, 'index']) }}"
           class="page-tab {{ request()->segment(1) == 'printers' ? 'page-tab--active' : '' }}">
            {{ __('printer.receipt_printers') }}
        </a>
    @endcan

    {{-- 6. Les taux d'imposition --}}
    @if(auth()->user()->can('tax_rate.view') || auth()->user()->can('tax_rate.create'))
        <a href="{{ action([\App\Http\Controllers\TaxRateController::class, 'index']) }}"
           class="page-tab {{ request()->segment(1) == 'tax-rates' ? 'page-tab--active' : '' }}">
            {{ __('tax_rate.tax_rates') }}
        </a>
    @endif

    {{-- 7. Tables (module restaurant — visible si activé) --}}
    @if(in_array('tables', session('business.enabled_modules', [])) && auth()->user()->can('access_tables'))
        <a href="{{ action([\App\Http\Controllers\Restaurant\TableController::class, 'index']) }}"
           class="page-tab {{ (request()->segment(1) == 'modules' && request()->segment(2) == 'tables') ? 'page-tab--active' : '' }}">
            {{ __('restaurant.tables') }}
        </a>
    @endif

    {{-- 8. Modificateurs (module restaurant — visible si activé) --}}
    @if(in_array('modifiers', session('business.enabled_modules', [])) && (auth()->user()->can('product.view') || auth()->user()->can('product.create')))
        <a href="{{ action([\App\Http\Controllers\Restaurant\ModifierSetsController::class, 'index']) }}"
           class="page-tab {{ (request()->segment(1) == 'modules' && request()->segment(2) == 'modifiers') ? 'page-tab--active' : '' }}">
            {{ __('restaurant.modifiers') }}
        </a>
    @endif

    {{-- 9. Types de service (module — visible si activé) --}}
    @if(in_array('types_of_service', session('business.enabled_modules', [])) && auth()->user()->can('access_types_of_service'))
        <a href="{{ action([\App\Http\Controllers\TypesOfServiceController::class, 'index']) }}"
           class="page-tab {{ request()->segment(1) == 'types-of-service' ? 'page-tab--active' : '' }}">
            {{ __('lang_v1.types_of_service') }}
        </a>
    @endif

</div>

<style>
/* =============================================================
   PAGE TABS — Paramètres
   Même charte que la sidebar : orange #FB9E05, fond blanc.
   Compatible RTL (arabe) et LTR (français).
============================================================= */

.page-tabs {
    display:       flex;
    align-items:   center;
    gap:           4px;
    padding:       10px 24px;
    background:    #ffffff;
    border-bottom: 1px solid #e8edf2;
    position:      sticky;
    top:           0;
    z-index:       40;
    box-shadow:    0 1px 6px rgba(0, 0, 0, 0.05);
    /* Scroll horizontal silencieux sur mobile */
    overflow-x:    auto;
    overflow-y:    hidden;
    scrollbar-width: none;
    flex-wrap:     nowrap;
}

.page-tabs::-webkit-scrollbar {
    display: none;
}

/* ── Onglet de base ─────────────────────────────────────────── */
.page-tab {
    display:         inline-flex;
    align-items:     center;
    padding:         7px 16px;
    border-radius:   8px;
    font-size:       13px;
    font-weight:     500;
    font-family:     'Poppins', sans-serif;
    color:           #64748b;
    text-decoration: none;
    white-space:     nowrap;
    flex-shrink:     0;
    transition:      background-color 0.15s ease,
                     color            0.15s ease,
                     box-shadow       0.15s ease;
}

/* ── Survol ─────────────────────────────────────────────────── */
.page-tab:hover {
    background-color: rgba(251, 158, 5, 0.08);
    color:            #D97F00;
}

/* ── Onglet actif ───────────────────────────────────────────── */
.page-tab--active {
    background: linear-gradient(135deg, #D97F00, #FB9E05);
    color:      #ffffff !important;
    box-shadow: 0 3px 10px rgba(251, 158, 5, 0.28);
    font-weight: 600;
}

/* ── Mobile ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .page-tabs {
        padding: 8px 12px;
        gap:     2px;
    }

    .page-tab {
        padding:   6px 10px;
        font-size: 12px;
    }
}
</style>