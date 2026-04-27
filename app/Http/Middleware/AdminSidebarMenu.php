<?php

namespace App\Http\Middleware;

use App\Utils\ModuleUtil;
use Closure;
use Menu;
use Modules\CustomDashboard\Entities\CustomDashboard;

class AdminSidebarMenu
{
    public function handle($request, Closure $next)
    {
        if ($request->ajax()) {
            return $next($request);
        }

        Menu::create('admin-sidebar-menu', function ($menu) {
            $enabled_modules = !empty(session('business.enabled_modules'))
                ? session('business.enabled_modules') : [];

            $is_admin = auth()->user()->hasRole('Admin#' . session('business.id'));

            // ============================================================
            // ACCUEIL
            // ============================================================
            $menu->url(
                action([\App\Http\Controllers\HomeController::class, 'index']),
                __('home.home'),
                [
                    'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5 tw-shrink-0" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M10 12h4v4h-4z"/></svg>',
                    'active' => request()->segment(1) == 'home',
                ]
            )->order(5);

            // ============================================================
            // GESTION DES UTILISATEURS → direct link → index
            // Submenus (Users / Roles / Agents) are rendered as page tabs
            // ============================================================
            if (auth()->user()->can('user.view') || auth()->user()->can('roles.view')) {
                $menu->url(
                    action([\App\Http\Controllers\ManageUserController::class, 'index']),
                    __('user.users'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>',
                        'active' => in_array(request()->segment(1), ['users', 'roles', 'sales-commission-agents']),
                    ]
                )->order(10);
            }

           // ============================================================
// CONTACTS → default page → GROUPES DE CLIENTS
// ============================================================
$menu->url(
    action([\App\Http\Controllers\CustomerGroupController::class, 'index']),
    __('contact.contacts'),
    [
        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M20 6v12a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2z"/>
        <path d="M10 16h6"/>
        <path d="M13 11m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
        <path d="M4 8h3"/>
        <path d="M4 12h3"/>
        <path d="M4 16h3"/>
        </svg>',

        'active' => request()->segment(1) == 'contacts'
                 || request()->segment(1) == 'customer-group',
    ]
)->order(15);

            // ============================================================
            // PRODUITS → direct link → index
            // Submenus (Ajouter / Prix / Étiquettes / Catégories…) become page tabs
            // ============================================================
            if (auth()->user()->can('product.view')) {
                $menu->url(
                    action([\App\Http\Controllers\ProductController::class, 'index']),
                    __('business.product'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M8.2 9.8l7.6 -4.6"/><path d="M12 12v9"/><path d="M12 12l-8 -4.5"/></svg>',
                        'active' => in_array(request()->segment(1), [
                            'products', 'variation-templates', 'units',
                            'taxonomies', 'brands', 'labels', 'update-product-price',
                        ]),
                    ]
                )->order(20);
            }

            // ============================================================
            // ACHATS → direct link → index
            // Submenus (Ajouter / Retours) become page tabs
            // ============================================================
            if (in_array('purchases', $enabled_modules)
                && (auth()->user()->can('purchase.view') || auth()->user()->can('view_own_purchase'))) {
                $menu->url(
                    action([\App\Http\Controllers\PurchaseController::class, 'index']),
                    __('purchase.purchases'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3v12"/><path d="M16 11l-4 4l-4 -4"/><path d="M3 12a9 9 0 0 0 18 0"/></svg>',
                        'active' => in_array(request()->segment(1), ['purchases', 'purchase-return']),
                    ]
                )->order(30);
            }

            // ============================================================
            // VENTES → direct link → index
            // Submenus (POS / Devis / Retours / Remises…) become page tabs
            // ============================================================
            if ($is_admin || auth()->user()->hasAnyPermission([
                'sell.view', 'sell.create', 'direct_sell.access', 'view_own_sell_only',
                'view_commission_agent_sell', 'access_sell_return', 'access_own_sell_return',
            ])) {
                $menu->url(
                    action([\App\Http\Controllers\SellController::class, 'index']),
                    __('business.sale'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 15v-12"/><path d="M16 7l-4 -4l-4 4"/><path d="M3 12a9 9 0 0 0 18 0"/></svg>',
                        'active' => in_array(request()->segment(1), [
                            'sells', 'pos', 'sell-return', 'discount',
                        ]),
                    ]
                )->order(35);
            }

            // ============================================================
            // TRANSFERTS DE STOCK → direct link
            // ============================================================
            if (in_array('stock_transfers', $enabled_modules)
                && (auth()->user()->can('stock_transfer.view') || auth()->user()->can('stock_transfer.view_own'))) {
                $menu->url(
                    action([\App\Http\Controllers\StockTransferController::class, 'index']),
                    __('lang_v1.stock_transfers'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17h-2v-4m-1 -8h11v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"/><path d="M3 9l4 0"/></svg>',
                        'active' => request()->segment(1) == 'stock-transfers',
                    ]
                )->order(45);
            }

            // ============================================================
            // AJUSTEMENT DES STOCKS → direct link
            // ============================================================
            if (in_array('stock_adjustment', $enabled_modules)
                && (auth()->user()->can('stock_adjustment.view') || auth()->user()->can('view_own_stock_adjustment'))) {
                $menu->url(
                    action([\App\Http\Controllers\StockAdjustmentController::class, 'index']),
                    __('stock_adjustment.stock_adjustment'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 6m-8 0a8 3 0 1 0 16 0a8 3 0 1 0 -16 0"/><path d="M4 6v6a8 3 0 0 0 16 0v-6"/><path d="M4 12v6a8 3 0 0 0 16 0v-6"/></svg>',
                        'active' => request()->segment(1) == 'stock-adjustments',
                    ]
                )->order(47);
            }

            // ============================================================
            // DÉPENSES → direct link → index
            // Submenus (Ajouter / Catégories) become page tabs
            // ============================================================
            if (in_array('expenses', $enabled_modules)
                && (auth()->user()->can('all_expense.access') || auth()->user()->can('view_own_expense'))) {
                $menu->url(
                    action([\App\Http\Controllers\ExpenseController::class, 'index']),
                    __('expense.expenses'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16l-3 -2l-2 2l-2 -2l-2 2l-2 -2l-3 2"/><path d="M14.8 8a2 2 0 0 0 -1.8 -1h-2a2 2 0 1 0 0 4h2a2 2 0 1 1 0 4h-2a2 2 0 0 1 -1.8 -1"/><path d="M12 6v10"/></svg>',
                        'active' => in_array(request()->segment(1), ['expenses', 'expense-categories', 'import-expense']),
                    ]
                )->order(50);
            }

            // ============================================================
            // COMPTES DE PAIEMENT → direct link → index
            // Submenus (Bilan / Balance…) become page tabs
            // ============================================================
            if (auth()->user()->can('account.access') && in_array('account', $enabled_modules)) {
                $menu->url(
                    action([\App\Http\Controllers\AccountController::class, 'index']),
                    __('lang_v1.payment_accounts'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"/><path d="M3 10l18 0"/><path d="M7 15l.01 0"/><path d="M11 15l2 0"/></svg>',
                        'active' => request()->segment(1) == 'account',
                    ]
                )->order(55);
            }

            // ============================================================
            // RAPPORTS → direct link → profit-loss (or first report)
            // All sub-reports become page tabs
            // ============================================================
            if (auth()->user()->can('purchase_n_sell_report.view')
                || auth()->user()->can('contacts_report.view')
                || auth()->user()->can('stock_report.view')
                || auth()->user()->can('profit_loss_report.view')
                || auth()->user()->can('expense_report.view')) {
                $menu->url(
                    action([\App\Http\Controllers\ReportController::class, 'getProfitLoss']),
                    __('report.reports'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697"/><path d="M18 14v4h4"/><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2"/><path d="M8 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/><path d="M8 11h4"/><path d="M8 15h3"/></svg>',
                        'active' => request()->segment(1) == 'reports',
                        'id'     => 'tour_step8',
                    ]
                )->order(60);
            }

            // ============================================================
            // SAUVEGARDE
            // ============================================================
            if (auth()->user()->can('backup')) {
                $menu->url(
                    action([\App\Http\Controllers\BackUpController::class, 'index']),
                    __('lang_v1.backup'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 18.004h-5.343c-2.572 -.004 -4.657 -2.011 -4.657 -4.487c0 -2.475 2.085 -4.482 4.657 -4.482c.393 -1.762 1.794 -3.2 3.675 -3.773c1.88 -.572 3.956 -.193 5.444 1c1.488 1.19 2.162 3.007 1.77 4.769h.99c1.38 0 2.57 .811 3.128 1.986"/><path d="M19 22v-6"/><path d="M22 19l-3 -3l-3 3"/></svg>',
                        'active' => request()->segment(1) == 'backup',
                    ]
                )->order(65);
            }

            // ============================================================
            // MODULES
            // ============================================================
            if (auth()->user()->can('manage_modules')) {
                $menu->url(
                    action([\App\Http\Controllers\Install\ModulesController::class, 'index']),
                    __('lang_v1.modules'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 4l-8 4l8 4l8 -4l-8 -4"/><path d="M4 12l8 4l8 -4"/><path d="M4 16l8 4l8 -4"/></svg>',
                        'active' => request()->segment(1) == 'manage-modules',
                    ]
                )->order(66);
            }

            // ============================================================
            // MODÈLES DE NOTIFICATION
            // ============================================================
            if (auth()->user()->can('send_notifications')) {
                $menu->url(
                    action([\App\Http\Controllers\NotificationTemplateController::class, 'index']),
                    __('lang_v1.notification_templates'),
                    [
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M3 7l9 6l9 -6"/></svg>',
                        'active' => request()->segment(1) == 'notification-templates',
                    ]
                )->order(75);
            }
            // ============================================================
            // SAUVEGARDE
            // ─────────────────────────────────────────────────────────────
            // Ce lien est visible uniquement si l'utilisateur possède
            // la permission 'backup'. Dans UPOS/UltimatePOS cette
            // permission est assignée à l'Admin par défaut.
            // Route générée : /backup  (BackUpController@index)
            // ============================================================
            if (auth()->user()->can('backup')) {
                $menu->url(
                    action([\App\Http\Controllers\BackUpController::class, 'index']),
                    __('lang_v1.backup'),
                    [
                        // Icône "nuage avec flèche vers le haut" → représente
                        // l'action de sauvegarder/uploader vers un stockage.
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 18.004h-5.343c-2.572 -.004 -4.657 -2.011 -4.657 -4.487c0 -2.475 2.085 -4.482 4.657 -4.482c.393 -1.762 1.794 -3.2 3.675 -3.773c1.88 -.572 3.956 -.193 5.444 1c1.488 1.19 2.162 3.007 1.77 4.769h.99c1.38 0 2.57 .811 3.128 1.986"/><path d="M19 22v-6"/><path d="M22 19l-3 -3l-3 3"/></svg>',
                        // Détecte la page active pour appliquer le style orange
                        'active' => request()->segment(1) == 'backup',
                    ]
                )->order(65);
            }
 
            // ============================================================
            // MODULES
            // ─────────────────────────────────────────────────────────────
            // Ce lien est visible uniquement si l'utilisateur possède
            // la permission 'manage_modules'.
            // Route générée : /manage-modules  (ModulesController@index)
            // ============================================================
            if (auth()->user()->can('manage_modules')) {
                $menu->url(
                    action([\App\Http\Controllers\Install\ModulesController::class, 'index']),
                    __('lang_v1.modules'),
                    [
                        // Icône "couches empilées" → représente les modules/layers
                        'icon'   => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 4l-8 4l8 4l8 -4l-8 -4"/><path d="M4 12l8 4l8 -4"/><path d="M4 16l8 4l8 -4"/></svg>',
                        // Détecte la page active
                        'active' => request()->segment(1) == 'manage-modules',
                    ]
                )->order(66);
                
            }
 
            

            // ============================================================
            // PARAMÈTRES → dropdown (kept as requested)
            // ============================================================
            if (auth()->user()->can('business_settings.access')
        || auth()->user()->can('barcode_settings.access')
        || auth()->user()->can('invoice_settings.access')
        || auth()->user()->can('tax_rate.view')
        || auth()->user()->can('tax_rate.create')) {

        $menu->url(
            action([\App\Http\Controllers\BusinessController::class, 'getBusinessSettings']),
            __('business.settings'),
            [
                'icon' => '<svg class="tw-size-5 tw-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.999.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>',
                
                'active' => in_array(request()->segment(1), [
                    'business',
                    'business-location',
                    'invoice-schemes',
                    'invoice-layouts',
                    'barcodes',
                    'printers',
                    'tax-rates',
                    'types-of-service',
                ]),
                'id' => 'business_settings_link',
            ]
        )->order(80);
    }
        });

        // Modules inject their own menu items here
        $moduleUtil = new ModuleUtil;
        $moduleUtil->getModuleData('modifyAdminMenu');

        return $next($request);
    }
}
