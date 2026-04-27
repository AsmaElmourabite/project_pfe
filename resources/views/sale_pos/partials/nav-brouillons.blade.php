<div class="custom-nav">
    <ul class="nav nav-tabs">

        {{-- Liste des brouillons --}}
        @if(auth()->user()->can('sell.view'))
        <li class="{{ request()->segment(1) == 'sells' && request()->segment(2) == 'drafts' ? 'active' : '' }}">
            <a href="{{ url('/sells/drafts') }}">
                <i class="fa fa-file-text-o"></i> Liste des brouillons
            </a>
        </li>
        @endif

        {{-- Liste des citations --}}
        @if(auth()->user()->can('sell.view'))
        <li class="{{ request()->segment(1) == 'sells' && request()->segment(2) == 'quotations' ? 'active' : '' }}">
            <a href="{{ url('/sells/quotations') }}">
                <i class="fa fa-quote-right"></i> Liste des citations
            </a>
        </li>
        @endif

    </ul>
</div>