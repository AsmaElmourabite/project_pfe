@extends('layouts.app')
@section('title', __('messages.settings'))

@section('content')


<section class="content">
    @include('manufacturing::layouts.nav')

    {!! Form::open(['url' => action([\Modules\Manufacturing\Http\Controllers\SettingsController::class, 'store']), 'method' => 'post', 'id' => 'manufacturing_settings_form']) !!}

    <div class="box box-professional">
        <div class="box-header">
            <h3 class="box-title">@lang('messages.settings')</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('ref_no_prefix', __('manufacturing::lang.mfg_ref_no_prefix') . ':') !!}
                        {!! Form::text('ref_no_prefix', !empty($manufacturing_settings['ref_no_prefix']) ? $manufacturing_settings['ref_no_prefix'] : null, [
                            'placeholder' => __('manufacturing::lang.mfg_ref_no_prefix'),
                            'class' => 'form-control'
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <br>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('disable_editing_ingredient_qty', 1,
                                    !empty($manufacturing_settings['disable_editing_ingredient_qty']),
                                    ['class' => 'input-icheck', 'id' => 'disable_editing_ingredient_qty']
                                ) !!}
                                @lang('manufacturing::lang.disable_editing_ingredient_qty')
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <br>
                        <div class="checkbox">
                            <label>
                                {!! Form::checkbox('enable_updating_product_price', 1,
                                    !empty($manufacturing_settings['enable_updating_product_price']),
                                    ['class' => 'input-icheck', 'id' => 'enable_updating_product_price']
                                ) !!}
                                @lang('manufacturing::lang.enable_editing_product_price_after_production')
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row tw-mt-4">
                <div class="col-md-12 tw-text-right">
                    <button type="submit"
                        class="tw-inline-flex tw-items-center tw-gap-2 tw-px-5 tw-py-2 tw-text-sm tw-font-600 tw-rounded-lg tw-text-white tw-transition-all tw-duration-200"
                        style="background: linear-gradient(135deg, #FB9E05 0%, #d4840a 100%); box-shadow: 0 2px 8px rgba(251,158,5,0.30);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                            <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                            <path d="M17 17h-11v-14h-2"/>
                            <path d="M6 5l14 1l-1 7h-13"/>
                        </svg>
                        @lang('messages.update')
                    </button>
                </div>
            </div>

            <div class="row tw-mt-4">
                <div class="col-md-12">
                    <p class="tw-text-xs tw-text-gray-400 tw-italic">
                        <i>{!! __('manufacturing::lang.version_info', ['version' => $version]) !!}</i>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {!! Form::close() !!}

</section>

@stop

@section('css')
<style>
.content-wrapper {
    background: #f0f2f5 !important;
}

.content {
    padding: 22px 26px !important;
}

.box.box-professional {
    background: #ffffff;
    border: 1px solid #e3e8ee;
    border-top: none !important;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
    margin-top: 12px;
    overflow: hidden;
    animation: fadeSlideIn 0.3s ease both;
}

@keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

.box.box-professional .box-header {
    padding: 14px 20px;
    background: #ffffff;
    border-bottom: 1px solid #e8ecf0;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex-wrap: nowrap;
    min-height: 54px;
    gap: 16px;
}

.box.box-professional .box-title {
    font-size: 0.88rem;
   
    color: #1e2a38;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin: 0;
    padding: 0;
    float: none !important;
    line-height: 1;
}
.box.box-professional .box-body {
    padding: 18px 20px;
}

.form-control {
    border-radius: 6px !important;
    border: 1px solid #d1d5db !important;
    font-size: 0.875rem !important;
    color: #374151 !important;
    transition: border-color 0.2s, box-shadow 0.2s !important;
}

.form-control:focus {
    border-color: #FB9E05 !important;
    box-shadow: 0 0 0 3px rgba(251, 158, 5, 0.13) !important;
    outline: none !important;
}

label {
    font-size: 0.83rem;
    font-weight: 600;
    color: #374151;
}

.table-responsive {
    border: none !important;
    overflow-x: auto;
}
</style>
@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        $(".file-input").fileinput(fileinput_setting);
    });
</script>
@endsection