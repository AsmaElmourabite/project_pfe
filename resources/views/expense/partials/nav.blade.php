<div class="ui-tabs">

    {{-- Liste des dépenses --}}
    @if(auth()->user()->can('expense.access'))
        <a href="{{ action([\App\Http\Controllers\ExpenseController::class, 'index']) }}"
           class="ui-tab {{ request()->is('expenses') ? 'ui-tab--active' : '' }}">
            Liste des dépenses
        </a>
    @endif

    {{-- Catégories de dépenses --}}
    @if(auth()->user()->can('expense.access'))
        <a href="{{ action([\App\Http\Controllers\ExpenseCategoryController::class, 'index']) }}"
           class="ui-tab {{ request()->is('expense-categories*') ? 'ui-tab--active' : '' }}">
            Catégories de dépenses
        </a>
    @endif

</div>

    