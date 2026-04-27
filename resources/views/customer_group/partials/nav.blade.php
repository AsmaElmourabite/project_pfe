<div class="ui-tabs">

    {{-- Fournisseurs --}}
    @can('supplier.view')
        <a href="{{ url('/contacts?type=supplier') }}"
           class="ui-tab {{ request()->input('type') == 'supplier' ? 'ui-tab--active' : '' }}">
            Fournisseurs
        </a>
    @endcan

    {{-- Clients --}}
    @can('customer.view')
        <a href="{{ url('/contacts?type=customer') }}"
           class="ui-tab {{ request()->input('type') == 'customer' ? 'ui-tab--active' : '' }}">
            Clients
        </a>
    @endcan

    {{-- Groupes --}}
    @can('customer.view')
        <a href="{{ url('/customer-group') }}"
           class="ui-tab {{ request()->is('customer-group*') ? 'ui-tab--active' : '' }}">
            Groupes
        </a>
    @endcan

    {{-- Importer --}}
    @if(auth()->user()->can('supplier.create') || auth()->user()->can('customer.create'))
        <a href="{{ url('/contacts/import') }}"
           class="ui-tab {{ request()->is('contacts/import') ? 'ui-tab--active' : '' }}">
            Importer
        </a>
    @endif

</div>