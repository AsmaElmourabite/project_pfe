
<div class="ui-tabs">

    {{-- 1. Paramètres d'entreprise --}}
    @can('business_settings.access')
        <a href="{{ action([\App\Http\Controllers\BusinessController::class, 'getBusinessSettings']) }}"
           class="ui-tab {{ request()->segment(1) == 'business' ? 'ui-tab--active' : '' }}">
            {{ __('business.business_settings') }}
        </a>
    @endcan

    {{-- 2. Sites commerciaux --}}
    @can('business_settings.access')
        <a href="{{ action([\App\Http\Controllers\BusinessLocationController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'business-location' ? 'ui-tab--active' : '' }}">
            {{ __('business.business_locations') }}
        </a>
    @endcan

    {{-- 3. Paramètres de facture --}}
    @can('invoice_settings.access')
        <a href="{{ action([\App\Http\Controllers\InvoiceSchemeController::class, 'index']) }}"
           class="ui-tab {{ in_array(request()->segment(1), ['invoice-schemes','invoice-layouts']) ? 'ui-tab--active' : '' }}">
            {{ __('invoice.invoice_settings') }}
        </a>
    @endcan

    {{-- 4. Code-barres --}}
    @can('barcode_settings.access')
        <a href="{{ action([\App\Http\Controllers\BarcodeController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'barcodes' ? 'ui-tab--active' : '' }}">
            {{ __('barcode.barcode_settings') }}
        </a>
    @endcan

    {{-- 5. Imprimantes --}}
    @can('access_printers')
        <a href="{{ action([\App\Http\Controllers\PrinterController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'printers' ? 'ui-tab--active' : '' }}">
            {{ __('printer.receipt_printers') }}
        </a>
    @endcan

    {{-- 6. Taxes --}}
    @if(auth()->user()->can('tax_rate.view') || auth()->user()->can('tax_rate.create'))
        <a href="{{ action([\App\Http\Controllers\TaxRateController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'tax-rates' ? 'ui-tab--active' : '' }}">
            {{ __('tax_rate.tax_rates') }}
        </a>
    @endif

    {{-- 7. Tables --}}
    @if(in_array('tables', session('business.enabled_modules', [])) && auth()->user()->can('access_tables'))
        <a href="{{ action([\App\Http\Controllers\Restaurant\TableController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'modules' && request()->segment(2) == 'tables' ? 'ui-tab--active' : '' }}">
            {{ __('restaurant.tables') }}
        </a>
    @endif

    {{-- 8. Modificateurs --}}
    @if(in_array('modifiers', session('business.enabled_modules', [])) && (auth()->user()->can('product.view') || auth()->user()->can('product.create')))
        <a href="{{ action([\App\Http\Controllers\Restaurant\ModifierSetsController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'modules' && request()->segment(2) == 'modifiers' ? 'ui-tab--active' : '' }}">
            {{ __('restaurant.modifiers') }}
        </a>
    @endif

    {{-- 9. Types de service --}}
    @if(in_array('types_of_service', session('business.enabled_modules', [])) && auth()->user()->can('access_types_of_service'))
        <a href="{{ action([\App\Http\Controllers\TypesOfServiceController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'types-of-service' ? 'ui-tab--active' : '' }}">
            {{ __('lang_v1.types_of_service') }}
        </a>
    @endif

</div>