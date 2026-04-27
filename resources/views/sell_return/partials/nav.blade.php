<div class="custom-nav">

    {{-- Liste Vendre Retour --}}
    @if(auth()->user()->can('sell.view'))
    <a href="{{ action([\App\Http\Controllers\SellReturnController::class, 'index']) }}"
       class="{{ request()->segment(1) == 'sell-return' ? 'active' : '' }}">
        <i class="fa fa-undo"></i>
        Liste Vendre Retour
    </a>
    @endif

    {{-- Envois --}}
    @if(auth()->user()->can('sell.view'))
    <a href="{{ url('/shipments') }}"
       class="{{ request()->segment(1) == 'shipments' ? 'active' : '' }}">
        <i class="fa fa-truck"></i>
        Envois
    </a>
    @endif

</div>