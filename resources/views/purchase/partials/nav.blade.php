<div class="ui-tabs">

    {{-- Liste des achats --}}
    @if(auth()->user()->can('purchase.view'))
        <a href="{{ route('purchases.index') }}"
           class="ui-tab {{ request()->routeIs('purchases.index') ? 'ui-tab--active' : '' }}">
            Liste des achats
        </a>
    @endif

    {{-- Retours achats --}}
    @if(auth()->user()->can('purchase.view'))
        <a href="{{ route('purchase-return.index') }}"
           class="ui-tab {{ request()->routeIs('purchase-return.*') ? 'ui-tab--active' : '' }}">
            Retours achats
        </a>
    @endif

    {{-- Bon de commande --}}
    @if(auth()->user()->can('purchase.view'))
        <a href="{{ route('purchase-order.index') }}"
           class="ui-tab {{ request()->routeIs('purchase-order.*') ? 'ui-tab--active' : '' }}">
            Bon de commande
        </a>
    @endif

    {{-- Purchase Requisition --}}
    <a href="{{ route('purchase-requisition.index') }}"
       class="ui-tab {{ request()->routeIs('purchase-requisition.*') ? 'ui-tab--active' : '' }}">
        Purchase Requisition
    </a>

</div>



