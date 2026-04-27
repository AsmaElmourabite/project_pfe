<div class="custom-nav">

    {{-- Imprimer les étiquettes --}}
    @if(auth()->user()->can('product.view'))
    <a href="{{ url('/labels/show') }}"
       class="{{ request()->segment(1) == 'labels' ? 'active' : '' }}">
        <i class="fa fa-barcode"></i>
        Imprimer les étiquettes
    </a>
    @endif

    {{-- Importer des produits --}}
    @if(auth()->user()->can('product.create'))
    <a href="{{ url('/import-products') }}"
       class="{{ request()->segment(1) == 'import-products' ? 'active' : '' }}">
        <i class="fa fa-upload"></i>
        Importer des produits
    </a>
    @endif

    {{-- Importer stock d'ouverture --}}
    @if(auth()->user()->can('product.create'))
    <a href="{{ url('/import-opening-stock') }}"
       class="{{ request()->segment(1) == 'import-opening-stock' ? 'active' : '' }}">
        <i class="fa fa-database"></i>
        Importer le stock d'ouverture
    </a>
    @endif

</div>