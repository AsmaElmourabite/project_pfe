<div class="ui-tabs">

    {{-- Toutes les ventes --}}
    @if(auth()->user()->can('sell.view'))
        <a href="{{ action([\App\Http\Controllers\SellController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'sells' && request()->segment(2) == null ? 'ui-tab--active' : '' }}">
            Toutes les ventes
        </a>
    @endif

    {{-- POS --}}
    @if(auth()->user()->can('sell.view'))
        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'pos' && request()->segment(2) == null ? 'ui-tab--active' : '' }}">
            Liste POS (PDV)
        </a>
    @endif

    {{-- Retour --}}
    @if(auth()->user()->can('sell.view'))
        <a href="{{ action([\App\Http\Controllers\SellReturnController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'sell-return' ? 'ui-tab--active' : '' }}">
            Liste Vendre Retour
        </a>
    @endif

    {{-- Réductions --}}
    @if(auth()->user()->can('discount.view'))
        <a href="{{ action([\App\Http\Controllers\DiscountController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'discount' ? 'ui-tab--active' : '' }}">
            Réductions
        </a>
    @endif

    {{-- Import --}}
    @if(auth()->user()->can('sell.create'))
        <a href="{{ url('/import-sales') }}"
           class="ui-tab {{ request()->segment(1) == 'import-sales' ? 'ui-tab--active' : '' }}">
            Ventes à l'importation
        </a>
    @endif

    {{-- Brouillons --}}
    @if(auth()->user()->can('sell.view'))
        <a href="{{ url('/sells/drafts') }}"
           class="ui-tab {{ request()->segment(1) == 'sells' && request()->segment(2) == 'drafts' ? 'ui-tab--active' : '' }}">
            Liste des brouillons
        </a>
    @endif

</div>