@extends('layouts.app')
@section('title', __('lang_v1.customer_groups'))

@section('content')

<section class="content">
    @include('customer_group.partials.nav')

    <div class="box box-professional">
        <div class="box-header">
            <h3 class="box-title">@lang('lang_v1.all_your_customer_groups')</h3>
            @can('customer.create')
                <div class="box-tools">
                    <a class="tw-dw-btn btn-modal"
                        data-href="{{ action([\App\Http\Controllers\CustomerGroupController::class, 'create']) }}"
                        data-container=".customer_groups_modal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        @lang('messages.add')
                    </a>
                </div>
            @endcan
        </div>
        <div class="box-body">
            @can('customer.view')
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="customer_groups_table">
                        <thead>
                            <tr>
                                <th>@lang('lang_v1.customer_group_name')</th>
                                <th>@lang('lang_v1.calculation_percentage')</th>
                                <th>@lang('lang_v1.selling_price_group')</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            @endcan
        </div>
    </div>

    <div class="modal fade customer_groups_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

</section>

@stop

@section('css')

@endsection

@section('javascript')
<script type="text/javascript">
    $(document).on('change', '#price_calculation_type', function() {
        var price_calculation_type = $(this).val();
        if (price_calculation_type == 'percentage') {
            $('.percentage-field').removeClass('hide');
            $('.selling_price_group-field').addClass('hide');
        } else {
            $('.percentage-field').addClass('hide');
            $('.selling_price_group-field').removeClass('hide');
        }
    })
</script>
@endsection
