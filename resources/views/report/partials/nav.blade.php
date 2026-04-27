<div class="ui-tabs">

    {{-- Performance & Ventes --}}
    @if(auth()->user()->can('profit_loss_report.view'))
        <a href="{{ url('/reports/profit-loss') }}"
           class="ui-tab {{ request()->is('reports/profit-loss') ? 'ui-tab--active' : '' }}">
            Performance & Ventes
        </a>
    @endif

    {{-- Produits & Stock --}}
    @if(auth()->user()->can('stock_report.view'))
        <a href="{{ url('/reports/stock-report') }}"
           class="ui-tab {{ request()->is('reports/stock-report') ? 'ui-tab--active' : '' }}">
            Produits & Stock
        </a>
    @endif

    {{-- Clients & Fournisseurs --}}
    @if(auth()->user()->can('contacts_report.view'))
        <a href="{{ url('/reports/customer-supplier') }}"
           class="ui-tab {{ request()->is('reports/customer-supplier') ? 'ui-tab--active' : '' }}">
            Clients & Fournisseurs
        </a>
    @endif

    {{-- Finance & Paiements --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
        <a href="{{ url('/reports/purchase-payment-report') }}"
           class="ui-tab {{ request()->is('reports/purchase-payment-report') ? 'ui-tab--active' : '' }}">
            Finance & Paiements
        </a>
    @endif

    {{-- Fiscal --}}
    @if(auth()->user()->can('tax_report.view'))
        <a href="{{ url('/reports/tax-report') }}"
           class="ui-tab {{ request()->is('reports/tax-report') ? 'ui-tab--active' : '' }}">
            Impôt
        </a>
    @endif

</div>