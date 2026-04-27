@extends('layouts.app')
@section('title', __('lang_v1.sales_commission_agents'))

@section('content')

<section class="content">

    <div class="row">
        <div class="col-md-12">

            <!-- NAV -->
            <div class="nav-tabs-custom">
                @include('manage_user.partials.nav')
            </div>

            <!-- BOX -->
            @component('components.widget', [
                'class' => 'box-professional',
                'title' => __('lang_v1.sales_commission_agents')
            ])

                @can('user.create')
                    @slot('tool')
                        <div class="box-tools">
                            <a class="tw-dw-btn btn-modal"
                               data-href="{{action([\App\Http\Controllers\SalesCommissionAgentController::class, 'create'])}}"
                               data-container=".commission_agent_modal">

                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                     viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2">
                                    <path d="M12 5l0 14"/>
                                    <path d="M5 12l14 0"/>
                                </svg>

                                @lang('messages.add')
                            </a>
                        </div>
                    @endslot
                @endcan

                @can('user.view')
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="sales_commission_agent_table">
                            <thead>
                                <tr>
                                    <th>@lang('user.name')</th>
                                    <th>@lang('business.email')</th>
                                    <th>@lang('lang_v1.contact_no')</th>
                                    <th>@lang('business.address')</th>
                                    <th>@lang('lang_v1.cmmsn_percent')</th>
                                    <th>@lang('messages.action')</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                @endcan

            @endcomponent

        </div>
    </div>

</section>

<div class="modal fade commission_agent_modal" tabindex="-1" role="dialog"></div>

@endsection
