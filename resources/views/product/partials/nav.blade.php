<div class="ui-tabs">

    {{-- Liste des produits --}}
    @if(auth()->user()->can('product.view'))
        <a href="{{ action([\App\Http\Controllers\ProductController::class, 'index']) }}"
           class="ui-tab {{ request()->is('products') ? 'ui-tab--active' : '' }}">
            Liste des produits
        </a>
    @endif

    {{-- Imprimer --}}
    @if(auth()->user()->can('product.view'))
        <a href="{{ url('/labels/show') }}"
           class="ui-tab {{ request()->is('labels*') ? 'ui-tab--active' : '' }}">
            Imprimer
        </a>
    @endif

    {{-- Variations --}}
    @if(auth()->user()->can('product.view'))
        <a href="{{ action([\App\Http\Controllers\VariationTemplateController::class, 'index']) }}"
           class="ui-tab {{ request()->is('variation-templates*') ? 'ui-tab--active' : '' }}">
            Variations
        </a>
    @endif

    {{-- Paramètres (Units) --}}
    @if(auth()->user()->can('unit.view'))
        <a href="{{ action([\App\Http\Controllers\UnitController::class, 'index']) }}"
           class="ui-tab {{ request()->is('units*') ? 'ui-tab--active' : '' }}">
            Paramètres
        </a>
    @endif

</div>