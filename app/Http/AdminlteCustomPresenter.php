<?php

namespace App\Http;

use Nwidart\Menus\Presenters\Presenter;

class AdminlteCustomPresenter extends Presenter
{
    // =========================================================
    // WRAPPER
    // =========================================================

    public function getOpenTagWrapper()
    {
        return '<ul class="sidebar-nav tw-flex tw-flex-col tw-items-stretch tw-gap-1 tw-list-none tw-p-0 tw-m-0">' . PHP_EOL;
    }

    public function getCloseTagWrapper()
    {
        return '</ul>' . PHP_EOL;
    }

    // =========================================================
    // SIMPLE LINK
    // =========================================================

    public function getMenuWithoutDropdownWrapper($item)
    {
        $active = $item->isActive() ? ' sidebar-item--active' : '';

        return sprintf(
            '<li class="sidebar-item%s tw-w-full">
                <a href="%s"
                   class="sidebar-link tw-flex tw-flex-col tw-items-center tw-justify-center
                          tw-py-2 tw-px-2 tw-w-full tw-rounded-xl tw-no-underline
                          tw-transition-all tw-duration-200 tw-cursor-pointer" %s>

                    <span class="sidebar-icon tw-flex tw-items-center tw-justify-center">%s</span>

                    <span class="sidebar-label tw-mt-1 tw-text-center tw-leading-tight tw-w-full"
                          style="font-size:11px;font-weight:600">%s</span>

                </a>
            </li>' . PHP_EOL,
            $active,
            $item->getUrl(),
            $item->getAttributes(),
            $this->resolveIcon($item->icon),
            $item->title
        );
    }

    // =========================================================
    // DROPDOWN
    // =========================================================

    public function getMenuWithDropDownWrapper($item)
    {
        $isOpen  = $item->hasActiveOnChild();
        $active  = ($item->isActive() || $isOpen) ? ' sidebar-item--active' : '';
        $panelId = 'sidebar-sub-' . str_replace(' ', '-', strtolower($item->title));
        $hidden  = $isOpen ? '' : ' tw-hidden';

        $toggle = sprintf(
            '<button type="button"
                onclick="toggleSidebarSubmenu(\'%s\')"
                class="sidebar-link tw-flex tw-flex-col tw-items-center tw-justify-center
                       tw-py-2 tw-px-1 tw-w-full tw-rounded-xl tw-border-0 tw-bg-transparent
                       tw-transition-all tw-duration-200 tw-cursor-pointer">

                <span class="sidebar-icon tw-flex tw-items-center tw-justify-center">%s</span>

                <span class="sidebar-label tw-mt-1 tw-text-center tw-leading-tight tw-w-full"
                      style="font-size:11px;font-weight:600">%s</span>

            </button>',
            $panelId,
            $this->resolveIcon($item->icon),
            $item->title
        );

        $children = $this->buildChildPanel($item, $panelId, $hidden);

        return sprintf(
            '<li class="sidebar-item%s tw-w-full tw-relative">%s%s</li>' . PHP_EOL,
            $active,
            $toggle,
            $children
        );
    }

    // =========================================================
    // CHILD PANEL — RTL aware
    // =========================================================

    private function buildChildPanel($item, string $panelId, string $hidden): string
    {
        if (!count($item->getChilds())) {
            return '';
        }

        $links = '';

        foreach ($item->getChilds() as $child) {
            $childActive = $child->isActive() ? ' sidebar-sublink--active' : '';

            $links .= sprintf(
                '<a href="%s"
                    class="sidebar-sublink%s tw-flex tw-items-center tw-gap-2
                           tw-px-4 tw-py-2.5 tw-text-sm tw-no-underline tw-rounded-lg
                           tw-transition-colors tw-duration-150" %s>%s</a>',
                $child->getUrl(),
                $childActive,
                $child->getAttributes(),
                $child->title
            );
        }

        return sprintf(
            '<div id="%s"
                  class="sidebar-submenu%s
                         tw-absolute tw-top-0 tw-z-50
                         ltr:tw-left-full ltr:tw-ml-2
                         rtl:tw-right-full rtl:tw-mr-2
                         tw-w-56 tw-rounded-xl tw-shadow-xl tw-py-2">%s</div>',
            $panelId,
            $hidden,
            $links
        );
    }

    // =========================================================
    // DIVIDER
    // =========================================================

    public function getDividerWrapper()
    {
        return '<li class="tw-my-1 tw-mx-3">
                    <div class="tw-border-t tw-border-gray-200 dark:tw-border-gray-700"></div>
                </li>' . PHP_EOL;
    }

    // =========================================================
    // HEADER
    // =========================================================

    public function getHeaderWrapper($item)
    {
        return '<li class="tw-px-3 tw-pt-3 tw-pb-1">
                    <span class="sidebar-section-label tw-block tw-text-center
                                 tw-text-xs tw-font-semibold tw-uppercase tw-tracking-widest">
                        ' . $item->title . '
                    </span>
                </li>' . PHP_EOL;
    }

    // =========================================================
    // ICON
    // =========================================================

    protected function resolveIcon($icon): string
    {
        if (!$icon) {
            return '<span class="tw-w-6 tw-h-6 tw-block"></span>';
        }

        if (strpos($icon, '<svg') !== false) {
            return $icon;
        }

        return '<i class="' . $icon . '" aria-hidden="true"
                   style="font-size:20px;width:27px;text-align:center;display:block;"></i>';
    }

    // =========================================================
    // ACTIVE HELPERS
    // =========================================================

    public function getActiveState($item, $state = '')
    {
        return $item->isActive() ? ' sidebar-item--active' : '';
    }

    public function getActiveStateOnChild($item, $state = '')
    {
        return $item->hasActiveOnChild() ? ' sidebar-item--active' : '';
    }
}

