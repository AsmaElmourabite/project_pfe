<div class="custom-nav">

    {{-- Unités --}}
    @if(auth()->user()->can('unit.view'))
    <a href="{{ route('units.index') }}"
       class="{{ request()->routeIs('units.*') ? 'active' : '' }}">
        <i class="fas fa-balance-scale"></i>
        Unités
    </a>
    @endif

    {{-- Garanties --}}
    @if(auth()->user()->can('warranty.view'))
    <a href="{{ route('warranties.index') }}"
       class="{{ request()->routeIs('warranties.*') ? 'active' : '' }}">
        <i class="fas fa-shield-alt"></i>
        Garanties
    </a>
    @endif

    {{-- Taxes --}}
    @if(auth()->user()->can('tax_rate.view'))
    <a href="{{ route('tax-rates.index') }}"
       class="{{ request()->routeIs('tax-rates.*') ? 'active' : '' }}">
        <i class="fas fa-percentage"></i>
        Taxes
    </a>
    @endif

    {{-- Marques --}}
    @if(auth()->user()->can('brand.view'))
    <a href="{{ route('brands.index') }}"
       class="{{ request()->routeIs('brands.*') ? 'active' : '' }}">
        <i class="fas fa-tags"></i>
        Marques
    </a>
    @endif

</div>