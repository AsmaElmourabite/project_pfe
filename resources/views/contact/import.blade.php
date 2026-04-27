@extends('layouts.app')
@section('title', __('lang_v1.import_contacts'))

@section('content')

<section class="content">
    @include('customer_group.partials.nav')

    @if (session('notification') || !empty($notification))
        <div class="row">
            <div class="col-sm-12">
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    @if(!empty($notification['msg']))
                        {{$notification['msg']}}
                    @elseif(session('notification.msg'))
                        {{ session('notification.msg') }}
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- BLOC IMPORT --}}
    <div class="box box-professional">
        <div class="box-header">
            <h3 class="box-title">@lang('lang_v1.import_contacts')</h3>
        </div>
        <div class="box-body">
            {!! Form::open(['url' => action([\App\Http\Controllers\ContactController::class, 'postImportContacts']), 'method' => 'post', 'enctype' => 'multipart/form-data']) !!}
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('name', __('product.file_to_import') . ':') !!}
                            {!! Form::file('contacts_csv', ['accept' => '.xls', 'required' => 'required']) !!}
                        </div>
                    </div>
                    <div class="col-sm-2" style="padding-top: 25px;">
                        <button type="submit" class="import-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3v12"/>
                                <path d="M16 11l-4 4l-4 -4"/>
                                <path d="M3 12a9 9 0 0 0 18 0"/>
                            </svg>
                            @lang('messages.submit')
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}

            <div style="margin-top: 20px;">
                <a href="{{ asset('files/import_contacts_csv_template.xls') }}" class="download-btn" download>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/>
                        <path d="M7 11l5 5l5 -5"/>
                        <path d="M12 4l0 12"/>
                    </svg>
                    @lang('lang_v1.download_template_file')
                </a>
            </div>
        </div>
    </div>

    {{-- BLOC INSTRUCTIONS --}}
    <div class="box box-professional" style="margin-top: 20px;">
        <div class="box-header">
            <h3 class="box-title">@lang('lang_v1.instructions')</h3>
        </div>
        <div class="box-body">
            <strong>@lang('lang_v1.instruction_line1')</strong><br>
            @lang('lang_v1.instruction_line2')
            <br><br>
            <div class="table-responsive">
                <table class="instructions-table">
                    <thead>
                        <tr>
                            <th>@lang('lang_v1.col_no')</th>
                            <th>@lang('lang_v1.col_name')</th>
                            <th>@lang('lang_v1.instruction')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>@lang('contact.contact_type') <small class="text-muted">(@lang('lang_v1.required'))</small></td><td>{!! __('lang_v1.import_contact_type_ins') !!}</td></tr>
                        <tr><td>2</td><td>@lang('business.prefix') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>3</td><td>@lang('business.first_name') <small class="text-muted">(@lang('lang_v1.required'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>4</td><td>@lang('lang_v1.middle_name') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>5</td><td>@lang('business.last_name') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>6</td><td>@lang('business.business_name') <br><small class="text-muted">(@lang('lang_v1.required_if_supplier'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>7</td><td>@lang('lang_v1.contact_id') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>@lang('lang_v1.contact_id_ins')</td></tr>
                        <tr><td>8</td><td>@lang('contact.tax_no') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>9</td><td>@lang('lang_v1.opening_balance') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>10</td><td>@lang('contact.pay_term') <br><small class="text-muted">(@lang('lang_v1.required_if_supplier'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>11</td><td>@lang('contact.pay_term_period') <br><small class="text-muted">(@lang('lang_v1.required_if_supplier'))</small></td><td><strong>@lang('lang_v1.pay_term_period_ins')</strong></td></tr>
                        <tr><td>12</td><td>@lang('lang_v1.credit_limit') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>13</td><td>@lang('business.email') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>14</td><td>@lang('contact.mobile') <small class="text-muted">(@lang('lang_v1.required'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>15</td><td>@lang('contact.alternate_contact_number') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>16</td><td>@lang('contact.landline') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>17</td><td>@lang('business.city') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>18</td><td>@lang('business.state') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>19</td><td>@lang('business.country') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>20</td><td>@lang('lang_v1.address_line_1') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>21</td><td>@lang('lang_v1.address_line_2') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>22</td><td>@lang('business.zip_code') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>23</td><td>@lang('lang_v1.dob') <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>@lang('lang_v1.dob_ins') ({{\Carbon::now()->format('Y-m-d')}})</td></tr>
                        @php $custom_labels = json_decode(session('business.custom_labels'), true); @endphp
                        <tr><td>24</td><td>{{ $custom_labels['contact']['custom_field_1'] ?? __('lang_v1.contact_custom_field1') }} <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>25</td><td>{{ $custom_labels['contact']['custom_field_2'] ?? __('lang_v1.contact_custom_field2') }} <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>26</td><td>{{ $custom_labels['contact']['custom_field_3'] ?? __('lang_v1.contact_custom_field3') }} <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                        <tr><td>27</td><td>{{ $custom_labels['contact']['custom_field_4'] ?? __('lang_v1.contact_custom_field4') }} <small class="text-muted">(@lang('lang_v1.optional'))</small></td><td>&nbsp;</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>

@endsection

@section('css')

@endsection