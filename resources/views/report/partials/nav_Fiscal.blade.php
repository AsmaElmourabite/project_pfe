<div class="custom-nav">

    {{-- Rapport d’impôt --}}
    @if(auth()->user()->can('tax_report.view'))
    <a href="{{ url('/reports/tax-report') }}"
       class="{{ request()->segment(2) == 'tax-report' ? 'active' : '' }}">
        Rapport d’impôt
    </a>
    @endif


    {{-- Journal d’activité --}}
    @if(auth()->user()->can('access_all_locations'))
    <a href="{{ url('/reports/activity-log') }}"
       class="{{ request()->segment(2) == 'activity-log' ? 'active' : '' }}">
        Journal d’activité
    </a>
    @endif

</div>