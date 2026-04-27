<section class=".ui-tabs">

    <div class="ui-tabs">

        {{-- Leave type --}}
        @can('essentials.crud_leave_type')
            <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsLeaveTypeController::class, 'index'])}}"
               class="ui-tab {{ request()->segment(2) == 'leave-type' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.leave_type')
            </a>
        @endcan

        {{-- Leave --}}
        @if(auth()->user()->can('essentials.crud_all_leave') || auth()->user()->can('essentials.crud_own_leave'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsLeaveController::class, 'index'])}}"
               class="ui-tab {{ request()->segment(2) == 'leave' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.leave')
            </a>
        @endif

        {{-- Attendance --}}
        @if(auth()->user()->can('essentials.crud_all_attendance') || auth()->user()->can('essentials.view_own_attendance'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\AttendanceController::class, 'index'])}}"
               class="ui-tab {{ request()->segment(2) == 'attendance' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.attendance')
            </a>
        @endif

        {{-- Payroll --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\PayrollController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'payroll' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.payroll')
        </a>

        {{-- Holiday --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsHolidayController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'holiday' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.holiday')
        </a>

        {{-- Departments --}}
        @can('essentials.crud_department')
            <a href="{{action([\App\Http\Controllers\TaxonomyController::class, 'index']) . '?type=hrm_department'}}"
               class="ui-tab {{ request()->get('type') == 'hrm_department' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.departments')
            </a>
        @endcan

        {{-- Designations --}}
        @can('essentials.crud_designation')
            <a href="{{action([\App\Http\Controllers\TaxonomyController::class, 'index']) . '?type=hrm_designation'}}"
               class="ui-tab {{ request()->get('type') == 'hrm_designation' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.designations')
            </a>
        @endcan

        {{-- Sales target --}}
        @if(auth()->user()->can('essentials.access_sales_target'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\SalesTargetController::class, 'index'])}}"
               class="ui-tab {{ request()->segment(2) == 'sales-target' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.sales_target')
            </a>
        @endif

        {{-- Settings --}}
        @if(auth()->user()->can('edit_essentials_settings'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsSettingsController::class, 'edit'])}}"
               class="ui-tab {{ request()->segment(2) == 'settings' ? 'ui-tab--active' : '' }}">
                @lang('business.settings')
            </a>
        @endif

    </div>

</section>
