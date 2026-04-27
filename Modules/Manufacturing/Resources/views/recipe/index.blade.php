@extends('layouts.app')
@section('title', __('manufacturing::lang.recipe'))

@section('content')




<section class="content">
    @include('manufacturing::layouts.nav')

    <div class="box box-professional">
        <div class="box-header">
            <h3 class="box-title">@lang('manufacturing::lang.recipe')</h3>
            @can('manufacturing.add_recipe')
                <div class="box-tools">
                    <button class="tw-dw-btn btn-modal"
                        data-container="#recipe_modal"
                        data-href="{{ action([\Modules\Manufacturing\Http\Controllers\RecipeController::class, 'create']) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/>
                            <path d="M5 12l14 0"/>
                        </svg>
                        @lang('messages.add')
                    </button>
                </div>
            @endcan
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="recipe_table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all-row" data-table-id="recipe_table"></th>
                            <th>@lang('manufacturing::lang.recipe')</th>
                            <th>@lang('product.category')</th>
                            <th>@lang('product.sub_category')</th>
                            <th>@lang('lang_v1.quantity')</th>
                            <th>@lang('lang_v1.price') @show_tooltip(__('manufacturing::lang.price_updated_live'))</th>
                            <th>@lang('sale.unit_price')</th>
                            <th>@lang('messages.action')</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td colspan="8">
                                <button type="button"
                                    class="tw-inline-flex tw-items-center tw-gap-1 tw-px-3 tw-py-1.5 tw-text-xs tw-font-600 tw-rounded-md tw-text-white tw-transition-all tw-duration-200"
                                    style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 2px 6px rgba(239,68,68,0.3);"
                                    id="mass_update_product_price">
                                    @lang('manufacturing::lang.update_product_price')
                                </button>
                                @show_tooltip(__('manufacturing::lang.update_product_price_help'))
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</section>

<div class="modal fade" id="recipe_modal" role="dialog"
    aria-labelledby="gridSystemModalLabel">
</div>

@stop

@section('css')

@endsection

@section('javascript')
    @include('manufacturing::layouts.partials.common_script')
@endsection
