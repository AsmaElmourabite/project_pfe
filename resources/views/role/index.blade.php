@extends('layouts.app')
@section('title', __('user.roles'))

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
                'title' => __('user.all_roles')
            ])

                @can('roles.create')
                    @slot('tool')
                        <div class="box-tools">
                            <a class="tw-dw-btn"
                               href="{{ action([\App\Http\Controllers\RoleController::class, 'create']) }}">
                                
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

                @can('roles.view')
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="roles_table">
                            <thead>
                                <tr>
                                    <th>@lang('user.roles')</th>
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

@stop


@section('javascript')
<script>
$(document).ready(function(){

    var roles_table = $('#roles_table').DataTable({
        processing: true,
        serverSide: true,
        fixedHeader: false,
        ajax: '/roles',
        columnDefs: [{
            targets: 1,
            orderable: false,
            searchable: false
        }]
    });

    $(document).on('click', 'button.delete_role_button', function(){

        swal({
            title: LANG.sure,
            text: LANG.confirm_delete_role,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {

            if (willDelete) {

                var href = $(this).data('href');

                $.ajax({
                    method: "DELETE",
                    url: href,
                    dataType: "json",
                    success: function(result){

                        if(result.success){
                            toastr.success(result.msg);
                            roles_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }

                    }
                });

            }

        });

    });

});
</script>
@endsection
