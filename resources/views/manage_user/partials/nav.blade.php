<div class="ui-tabs">

    {{-- Utilisateurs --}}
    <a href="{{ action([\App\Http\Controllers\ManageUserController::class, 'index']) }}"
       class="ui-tab {{ request()->segment(1) == 'users' && request()->segment(2) == null ? 'ui-tab--active' : '' }}">
        @lang('user.users')
    </a>

    {{-- Rôles --}}
    @can('roles.view')
        <a href="{{ action([\App\Http\Controllers\RoleController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'roles' ? 'ui-tab--active' : '' }}">
            @lang('user.roles')
        </a>
    @endcan

    {{-- Agents Commissions --}}
    @can('user.create')
        <a href="{{ action([\App\Http\Controllers\SalesCommissionAgentController::class, 'index']) }}"
           class="ui-tab {{ request()->segment(1) == 'sales-commission-agents' ? 'ui-tab--active' : '' }}">
            @lang('lang_v1.sales_commission_agents')
        </a>
    @endcan

</div>