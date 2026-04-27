<div class="custom-nav">

    {{-- Rapport Profit / Perte --}}
    @if(auth()->user()->can('profit_loss_report.view'))
    <a href="{{ url('/reports/profit-loss') }}"
       class="{{ request()->segment(2) == 'profit-loss' ? 'active' : '' }}">
        Rapport Profit / Perte
    </a>
    @endif


    {{-- Achat & Vente --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/purchase-sell') }}"
       class="{{ request()->segment(2) == 'purchase-sell' ? 'active' : '' }}">
        Achat & Vente
    </a>
    @endif


    {{-- Tendance des produits --}}
    @if(auth()->user()->can('trending_product_report.view'))
    <a href="{{ url('/reports/trending-products') }}"
       class="{{ request()->segment(2) == 'trending-products' ? 'active' : '' }}">
        Tendance des produits
    </a>
    @endif


    {{-- Rapport du représentant --}}
    @if(auth()->user()->can('sales_representative_report.view'))
    <a href="{{ url('/reports/sales-representative-report') }}"
       class="{{ request()->segment(2) == 'sales-representative-report' ? 'active' : '' }}">
        Rapport du représentant
    </a>
    @endif

</div>