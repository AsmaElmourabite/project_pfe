<div class="custom-nav">

    {{-- Commande client --}}
    @if(auth()->user()->can('sell.view'))
    <a href="{{ action([\App\Http\Controllers\SalesOrderController::class, 'index']) }}"
       class="{{ request()->segment(1) == 'sales-order' ? 'active' : '' }}">
        <i class="fa fa-file-text-o"></i>
        Commande client
    </a>
    @endif

    {{-- Toutes les ventes --}}
    @if(auth()->user()->can('sell.view'))
    <a href="{{ action([\App\Http\Controllers\SellController::class, 'index']) }}"
       class="{{ request()->segment(1) == 'sells' && request()->segment(2) == null ? 'active' : '' }}">
        <i class="fa fa-list"></i>
        Toutes les ventes
    </a>
    @endif

</div>