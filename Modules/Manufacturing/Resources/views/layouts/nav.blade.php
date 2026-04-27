<section class="no-print tw-mt-1 tw-px-1">

    <div class="tw-flex tw-flex-wrap tw-gap-1 
                tw-border-b tw-border-gray-200 
                tw-bg-white 
                tw-px-2">

        {{-- Recette --}}
        @can('manufacturing.access_recipe')
            <a href="{{ action([\Modules\Manufacturing\Http\Controllers\RecipeController::class, 'index']) }}"
               class="tw-px-5 tw-py-3 tw-text-sm tw-font-medium tw-relative tw-rounded-t-lg
               {{ request()->segment(1) == 'manufacturing' && in_array(request()->segment(2), ['recipe', 'add-ingredient'])
                  ? 'tw-text-[#FB9E05] tw-border-b-2 tw-border-[#FB9E05] tw-bg-orange-50'
                  : 'tw-text-gray-600 hover:tw-text-[#FB9E05] hover:tw-bg-gray-50' }}">

                @lang('manufacturing::lang.recipe')
            </a>
        @endcan

        {{-- Production --}}
        @can('manufacturing.access_production')
            <a href="{{ action([\Modules\Manufacturing\Http\Controllers\ProductionController::class, 'index']) }}"
               class="tw-px-5 tw-py-3 tw-text-sm tw-font-medium tw-relative tw-rounded-t-lg
               {{ request()->segment(2) == 'production' && empty(request()->segment(3))
                  ? 'tw-text-[#FB9E05] tw-border-b-2 tw-border-[#FB9E05] tw-bg-orange-50'
                  : 'tw-text-gray-600 hover:tw-text-[#FB9E05] hover:tw-bg-gray-50' }}">

                @lang('manufacturing::lang.production')
            </a>

            {{-- Paramètres --}}
            <a href="{{ action([\Modules\Manufacturing\Http\Controllers\SettingsController::class, 'index']) }}"
               class="tw-px-5 tw-py-3 tw-text-sm tw-font-medium tw-relative tw-rounded-t-lg
               {{ request()->segment(1) == 'manufacturing' && request()->segment(2) == 'settings'
                  ? 'tw-text-[#FB9E05] tw-border-b-2 tw-border-[#FB9E05] tw-bg-orange-50'
                  : 'tw-text-gray-600 hover:tw-text-[#FB9E05] hover:tw-bg-gray-50' }}">

                @lang('messages.settings')
            </a>

            {{-- Rapport --}}
            <a href="{{ action([\Modules\Manufacturing\Http\Controllers\ProductionController::class, 'getManufacturingReport']) }}"
               class="tw-px-5 tw-py-3 tw-text-sm tw-font-medium tw-relative tw-rounded-t-lg
               {{ request()->segment(2) == 'report'
                  ? 'tw-text-[#FB9E05] tw-border-b-2 tw-border-[#FB9E05] tw-bg-orange-50'
                  : 'tw-text-gray-600 hover:tw-text-[#FB9E05] hover:tw-bg-gray-50' }}">

                @lang('manufacturing::lang.manufacturing_report')
            </a>
        @endcan

    </div>
</section>