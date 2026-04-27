@extends('layouts.app')
@section('title', __('manufacturing::lang.production'))

@section('content')





<section class="content">
     @include('manufacturing::layouts.nav')

    {{-- FILTRES --}}
    <div class="box box-professional" style="margin-bottom: 16px;">
        <div class="box-header">
            <h3 class="box-title">@lang('report.filters')</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('productstion_list_filter_location_id', __('purchase.business_location') . ':') !!}
                        {!! Form::select('productstion_list_filter_location_id', $business_locations, null, [
                            'class' => 'form-control select2',
                            'style' => 'width:100%',
                            'placeholder' => __('lang_v1.all')
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('production_list_filter_date_range', __('report.date_range') . ':') !!}
                        {!! Form::text('production_list_filter_date_range', null, [
                            'placeholder' => __('lang_v1.select_a_date_range'),
                            'class' => 'form-control',
                            'readonly'
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <br>
                        <label>
                            {!! Form::checkbox('production_list_is_final', 1, false, [
                                'class' => 'input-icheck',
                                'id' => 'production_list_is_final'
                            ]) !!}
                            {{ __('manufacturing::lang.finalize') }}
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLEAU --}}
    <div class="box box-professional">
        <div class="box-header">
            <h3 class="box-title">@lang('manufacturing::lang.production')</h3>
            <div class="box-tools">
                <a class="tw-dw-btn"
                   href="{{ action([\Modules\Manufacturing\Http\Controllers\ProductionController::class, 'create']) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/>
                        <path d="M5 12l14 0"/>
                    </svg>
                    @lang('messages.add')
                </a>
            </div>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="productions_table">
                    <thead>
                        <tr>
                            <th>@lang('messages.date')</th>
                            <th>@lang('purchase.ref_no')</th>
                            <th>@lang('purchase.location')</th>
                            <th>@lang('sale.product')</th>
                            <th>@lang('lang_v1.quantity')</th>
                            <th>@lang('manufacturing::lang.total_cost')</th>
                            <th>@lang('messages.action')</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

</section>

<div class="modal fade" id="recipe_modal" tabindex="-1" role="dialog"
    aria-labelledby="gridSystemModalLabel">
</div>

@stop

@section('css')

@endsection

@section('javascript')
    @include('manufacturing::layouts.partials.common_script')
@endsection