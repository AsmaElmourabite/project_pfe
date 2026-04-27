<div class="ui-tabs">

    {{-- Sync log --}}
    <a href="{{action('\Modules\Woocommerce\Http\Controllers\WoocommerceController@viewSyncLog')}}"
       class="ui-tab {{ request()->is('woocommerce/view-sync-log') ? 'ui-tab--active' : '' }}">
        @lang('woocommerce::lang.sync_log')
    </a>

    {{-- API settings --}}
    @if (auth()->user()->can('woocommerce.access_woocommerce_api_settings'))
    <a href="{{action('\Modules\Woocommerce\Http\Controllers\WoocommerceController@apiSettings')}}"
       class="ui-tab {{ request()->is('woocommerce/api-settings') ? 'ui-tab--active' : '' }}">
        @lang('woocommerce::lang.api_settings')
    </a>
    @endif

</div>