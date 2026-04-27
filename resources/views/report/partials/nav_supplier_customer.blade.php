<div class="custom-nav">

    {{-- Rapport fournisseur et client --}}
    @if(auth()->user()->can('contacts_report.view'))
    <a href="{{ url('/reports/customer-supplier') }}"
       class="{{ request()->segment(2) == 'customer-supplier' ? 'active' : '' }}">
        Rapport fournisseur et client
    </a>
    @endif


    {{-- Rapport des groupes de clients --}}
    @if(auth()->user()->can('contacts_report.view'))
    <a href="{{ url('/reports/customer-group') }}"
       class="{{ request()->segment(2) == 'customer-group' ? 'active' : '' }}">
        Rapport des groupes de clients
    </a>
    @endif

</div>