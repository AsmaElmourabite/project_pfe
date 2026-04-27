<section class="no-print">

    <div class="ui-tabs">

        {{-- Todo --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\ToDoController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'todo' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.todo')
        </a>

        {{-- Documents --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\DocumentController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'document' && request()->get('type') != 'memos' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.document')
        </a>

        {{-- Memos --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\DocumentController::class, 'index']) .'?type=memos'}}"
           class="ui-tab {{ request()->segment(2) == 'document' && request()->get('type') == 'memos' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.memos')
        </a>

        {{-- Reminders --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\ReminderController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'reminder' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.reminders')
        </a>

        {{-- Messages --}}
        @if (auth()->user()->can('essentials.view_message') || auth()->user()->can('essentials.create_message'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsMessageController::class, 'index'])}}"
               class="ui-tab {{ request()->segment(2) == 'messages' ? 'ui-tab--active' : '' }}">
                @lang('essentials::lang.messages')
            </a>
        @endif

        {{-- Knowledge base --}}
        <a href="{{action([\Modules\Essentials\Http\Controllers\KnowledgeBaseController::class, 'index'])}}"
           class="ui-tab {{ request()->segment(2) == 'knowledge-base' ? 'ui-tab--active' : '' }}">
            @lang('essentials::lang.knowledge_base')
        </a>

        {{-- Settings --}}
        @if (auth()->user()->can('edit_essentials_settings'))
            <a href="{{action([\Modules\Essentials\Http\Controllers\EssentialsSettingsController::class, 'edit'])}}"
               class="ui-tab {{ request()->segment(2) == 'settings' ? 'ui-tab--active' : '' }}">
                @lang('business.settings')
            </a>
        @endif

    </div>

</section>