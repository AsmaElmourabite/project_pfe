<div class="custom-nav">

    {{-- Rapport de stock --}}
    @if(auth()->user()->can('stock_report.view'))
    <a href="{{ url('/reports/stock-report') }}"
       class="{{ request()->segment(2) == 'stock-report' ? 'active' : '' }}">
        Rapport de stock
    </a>
    @endif


    {{-- Rapport d’ajustement --}}
    @if(auth()->user()->can('stock_report.view'))
    <a href="{{ url('/reports/stock-adjustment-report') }}"
       class="{{ request()->segment(2) == 'stock-adjustment-report' ? 'active' : '' }}">
        Rapport d’ajustement
    </a>
    @endif


    {{-- Rapport d’articles --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/items-report') }}"
       class="{{ request()->segment(2) == 'items-report' ? 'active' : '' }}">
        Rapport d’articles
    </a>
    @endif


    {{-- Rapport d’achat de produit --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/product-purchase-report') }}"
       class="{{ request()->segment(2) == 'product-purchase-report' ? 'active' : '' }}">
        Rapport d’achat de produit
    </a>
    @endif


    {{-- Rapport de vente de produit --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/product-sell-report') }}"
       class="{{ request()->segment(2) == 'product-sell-report' ? 'active' : '' }}">
        Rapport de vente de produit
    </a>
    @endif

</div>