@extends('layouts.app')
@section('title', __( 'user.users' ))

@section('content')

<!-- Main content -->
<section class="content">

    
    @include('manage_user.partials.nav')

<div class="tw-mt-4"></div>

@component('components.widget', ['class' => 'box-professional', 'title' => __( 'user.all_users' )])
        @can('user.create')
            @slot('tool')
                <div class="box-tools">
                    <a class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full" href="{{action([\App\Http\Controllers\ManageUserController::class, 'create'])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                        @lang('messages.add')
                    </a>
                </div>
            @endslot
        @endcan

        @can('user.view')
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="users_table">
                    <thead>
                        <tr>
                            <th>@lang('business.username')</th>
                            <th>@lang('user.name')</th>
                            <th>@lang('user.role')</th>
                            <th>@lang('business.email')</th>
                            <th>@lang('messages.action')</th>
                        </tr>
                    </thead>
                </table>
            </div>
        @endcan

    @endcomponent

    <div class="modal fade user_modal" tabindex="-1" role="dialog"></div>

</section>
<!-- /.content -->

@stop


@section('javascript')
<script>
$(document).ready(function(){

    var users_table = $('#users_table').DataTable({
        processing: true,
        serverSide: true,
        fixedHeader:false,
        ajax: '/users',
        columnDefs: [{
            "targets":[4],
            "orderable":false,
            "searchable":false
        }],
        columns:[
            {data:"username"},
            {data:"full_name"},
            {data:"role"},
            {data:"email"},
            {data:"action"}
        ]
    });

    $(document).on('click','button.delete_user_button',function(){

        swal({
            title: LANG.sure,
            text: LANG.confirm_delete_user,
            icon:"warning",
            buttons:true,
            dangerMode:true,
        }).then((willDelete)=>{

            if(willDelete){

                var href=$(this).data('href');

                $.ajax({
                    method:"DELETE",
                    url:href,
                    dataType:"json",
                    success:function(result){

                        if(result.success==true){
                            toastr.success(result.msg);
                            users_table.ajax.reload();
                        }else{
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