<div class="ui-tabs">

    @if(auth()->user()->can('account.access'))
        <a href="{{ action([\App\Http\Controllers\AccountController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1)=='account' && request()->segment(2)=='account' ? 'ui-tab--active' : '' }}">
            Liste des comptes
        </a>

        <a href="{{ url('account/balance-sheet') }}"
           class="ui-tab {{ request()->segment(2)=='balance-sheet' ? 'ui-tab--active' : '' }}">
            Bilan
        </a>

        <a href="{{ url('account/trial-balance') }}"
           class="ui-tab {{ request()->segment(2)=='trial-balance' ? 'ui-tab--active' : '' }}">
            Balance d'essai
        </a>

        <a href="{{ url('account/cash-flow') }}"
           class="ui-tab {{ request()->segment(2)=='cash-flow' ? 'ui-tab--active' : '' }}">
            Flux de trésorerie
        </a>

        <a href="{{ url('account/payment-account-report') }}"
           class="ui-tab {{ request()->segment(2)=='payment-account-report' ? 'ui-tab--active' : '' }}">
            Rapport de compte de paiement
        </a>
    @endif

</div>