<div class="custom-nav">

    {{-- Rapport de paiement d'achat --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/purchase-payment-report') }}"
       class="{{ request()->segment(2) == 'purchase-payment-report' ? 'active' : '' }}">
        Rapport de paiement d'achat
    </a>
    @endif

    {{-- Vendre un rapport de paiement --}}
    @if(auth()->user()->can('purchase_n_sell_report.view'))
    <a href="{{ url('/reports/sell-payment-report') }}"
       class="{{ request()->segment(2) == 'sell-payment-report' ? 'active' : '' }}">
        Vendre un rapport de paiement
    </a>
    @endif

    {{-- Rapport de dépenses --}}
    @if(auth()->user()->can('expense_report.view'))
    <a href="{{ url('/reports/expense-report') }}"
       class="{{ request()->segment(2) == 'expense-report' ? 'active' : '' }}">
        Rapport de dépenses
    </a>
    @endif

    {{-- Rapport de caisse --}}
    @if(auth()->user()->can('register_report.view'))
    <a href="{{ url('/reports/register-report') }}"
       class="{{ request()->segment(2) == 'register-report' ? 'active' : '' }}">
        Rapport de caisse
    </a>
    @endif

</div>