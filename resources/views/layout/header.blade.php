@php
    $currentRouteTab = 'users';

    $initialActiveAction = '';
    if (session('active_form') === 'users_management' || old('active_form') === 'users_management' || request('open') === 'users') {
        $currentRouteTab = 'users';
        $initialActiveAction = 'users';
    } elseif (session('status') === 'password-updated' || $errors->hasBag('updatePassword') || request('open') === 'password') {
        $currentRouteTab = 'users';
        $initialActiveAction = 'password';
    } elseif (session('status') === 'profile-updated' || session('active_form') === 'profile_card' || old('active_form') === 'profile_card' || request('open') === 'profile') {
        $currentRouteTab = 'users';
        $initialActiveAction = 'profile';
    } elseif (request()->routeIs('dashboard.*')) {
        $currentRouteTab = 'users';
        $initialActiveAction = 'users';
    } elseif (request()->routeIs('stock-out.*') || request()->routeIs('stock-in-history.*') || request()->routeIs('products.stock-out.*')) {
        $currentRouteTab = 'main-menu';
        $initialActiveAction = request()->query('tab') === 'history' ? 'stock-out-history' : 'stock-out';
    } elseif (request()->routeIs('products.history*')) {
        $currentRouteTab = 'main-menu';
        $initialActiveAction = 'product-history';
    } elseif (request()->routeIs('purchase-products.*')) {
        $currentRouteTab = 'definitions';
        $initialActiveAction = 'purchase';
    } elseif (request()->routeIs('products.*')) {
        $currentRouteTab = 'definitions';
        $initialActiveAction = 'product';
    } elseif (request()->routeIs('accounts.*')) {
        $currentRouteTab = 'definitions';
        $initialActiveAction = 'accounts';
    } elseif (request()->routeIs('sale-invoices.*') || request()->routeIs('retail-invoices.*') || request()->routeIs('payment-vouchers.*') || request()->routeIs('receipt-vouchers.*') || request()->routeIs('reports.*')) {
        $currentRouteTab = 'main-menu';
        $initialActiveAction = request()->routeIs('retail-invoices.*')
            ? 'retail-invoice'
            : ((request()->routeIs('payment-vouchers.*') || request()->routeIs('receipt-vouchers.*'))
                ? 'payment-voucher'
                : (request()->routeIs('reports.*') ? 'reports' : 'sale-invoice'));
    }

    $hasInlineModals = request()->routeIs('dashboard.*') || request()->routeIs('accounts.*');
    $loggedInUser = auth()->user();
    $isSuperAdmin = $loggedInUser?->isSuperAdmin() ?? false;
    $hasModule = static fn (string $module): bool => $loggedInUser?->hasModule($module) ?? false;
    $showUsersTab = $hasModule('Add New Users');
    $showDefinitionsTab = $hasModule('Add New Customers') || $hasModule('Add New Product') || $hasModule('Add New Purchase Product');
    $showSalesGroup = $hasModule('Sale Invoice') || $hasModule('Retail Invoice') || $hasModule('Payment Voucher');
    $showReportsGroup = $hasModule('Invoice / Voucher Preview')
        || $hasModule('Ledger Report')
        || $hasModule('Debitors Report')
        || $hasModule('E Day Book Report')
        || $hasModule('CBM Report')
        || $hasModule('Retail Sale Report')
        || $hasModule('Purchase History');
    $showMainMenuTab = $showSalesGroup || $hasModule('Stock Management') || $showReportsGroup;
    $definitionsTargetRoute = $hasModule('Add New Customers')
        ? 'accounts.index'
        : ($hasModule('Add New Product') ? 'products.index' : 'purchase-products.index');
    $mainMenuTargets = [
        'Sale Invoice' => 'sale-invoices.create',
        'Retail Invoice' => 'retail-invoices.create',
        'Payment Voucher' => 'payment-vouchers.create',
        'Invoice / Voucher Preview' => 'reports.invoice-preview',
        'Ledger Report' => 'reports.ledger',
        'Debitors Report' => 'reports.debtor',
        'E Day Book Report' => 'reports.day-book',
        'CBM Report' => 'reports.cbm',
        'Retail Sale Report' => 'reports.retail-sale',
    ];
    $mainMenuTargetRoute = null;
    foreach ($mainMenuTargets as $module => $targetRoute) {
        if ($hasModule($module)) {
            $mainMenuTargetRoute = $targetRoute;
            break;
        }
    }
@endphp

<style>
    .ribbon-action-btn.ribbon-action-active {
        background: linear-gradient(to bottom, #fef3c7, #fde68a) !important;
        border: 1px solid #d97706 !important;
        border-bottom: 2px solid #b45309 !important;
        border-radius: 4px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
    }
    .ribbon-action-btn:not(.ribbon-action-active):hover {
        background-color: rgba(255, 255, 255, 0.7);
        border-radius: 4px;
    }
</style>

<header class="aftab-fixed-header fixed top-0 left-0 right-0 z-50"
        x-data="{ activeTab: '{{ $currentRouteTab }}', activeAction: '{{ $initialActiveAction }}', profileOpen: false }"
        @open-users-modal.window="activeAction = 'users'"
        @open-change-password-modal.window="activeAction = 'password'"
        @open-profile-modal.window="activeAction = 'profile'"
        @close-inline-modals.window="activeAction = ''">
    <!-- 1. Top Windows Application Title Bar (Blue) -->
    <div class="aftab-title-bar flex items-center justify-between px-3 h-8 select-none">
        <div class="flex items-center gap-2">
            <span class="aftab-title-icon flex items-center justify-center w-4 h-4 rounded text-[11px] bg-white/20 text-white border border-white/40">
                <i class="fas fa-cubes"></i>
            </span>
           <span class="aftab-title-text font-bold text-white text-xs tracking-wide">Aftab Traders Decorations Made in China Lights</span>
        </div>

        <div class="flex items-center gap-3">
            @if(auth()->check())
                <div class="header-profile-wrap" @click.outside="profileOpen = false">
                    <button type="button"
                            @click="profileOpen = !profileOpen"
                            class="header-profile-trigger"
                            :aria-expanded="profileOpen ? 'true' : 'false'"
                            title="Profile menu">
                        <span class="header-profile-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="header-profile-name">
                            {{ auth()->user()->full_name ?: auth()->user()->name }}
                        </span>
                        <i class="fas fa-chevron-down header-profile-chevron"></i>
                    </button>

                    <div x-show="profileOpen" x-cloak class="header-profile-menu">
                        @if ($hasInlineModals)
                            <button type="button" @click="profileOpen = false; activeTab = 'users'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'users' })); window.dispatchEvent(new CustomEvent('open-profile-modal'))">
                                <i class="fas fa-user"></i><span>Profile</span>
                            </button>
                            <button type="button" @click="profileOpen = false; activeTab = 'users'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'users' })); window.dispatchEvent(new CustomEvent('open-change-password-modal'))">
                                <i class="fas fa-key"></i><span>Update Password</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard.index', ['open' => 'profile']) }}" style="display:flex;align-items:center;gap:9px;padding:7px 12px;color:#243247;font-size:12px;font-weight:500;text-decoration:none;">
                                <i class="fas fa-user"></i><span>Profile</span>
                            </a>
                            <a href="{{ route('dashboard.index', ['open' => 'password']) }}" style="display:flex;align-items:center;gap:9px;padding:7px 12px;color:#243247;font-size:12px;font-weight:500;text-decoration:none;">
                                <i class="fas fa-key"></i><span>Update Password</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="header-profile-logout-form">
                            @csrf
                            <button type="submit">
                                <i class="fas fa-right-from-bracket"></i><span>Log Off</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <button type="button" onclick="toggleTheme()" class="theme-toggle-btn-small text-white/80 hover:text-white p-1 rounded" title="Toggle Theme">
                <i class="fas fa-moon text-xs"></i>
            </button>
        </div>
    </div>

    <!-- 2. Main Navigation Tabs Row (Dark Navy) -->
    <div class="aftab-tabs-bar flex items-end justify-between px-2 pt-1 h-8 select-none">
        <div class="flex items-end gap-4">
            <!-- Users Tab -->
            @if ($showUsersTab)
                <button type="button"
                        @click="@if ($hasInlineModals) activeTab = 'users'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'users' })); window.dispatchEvent(new CustomEvent('open-users-modal')) @else window.location.href = '{{ route('dashboard.index', ['open' => 'users']) }}' @endif"
                        :class="activeTab === 'users' ? 'active' : ''"
                        class="aftab-tab-btn">
                    Users
                </button>
            @endif

            <!-- Definitions Tab -->
            @if ($showDefinitionsTab)
                <button type="button"
                        @click="@if ($definitionsTargetRoute === 'accounts.index' && request()->routeIs('accounts.*')) activeTab = 'definitions'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'definitions' })); window.dispatchEvent(new CustomEvent('open-accounts-window')) @elseif ($definitionsTargetRoute === 'products.index' && request()->routeIs('products.*')) activeTab = 'definitions'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'definitions' })) @elseif ($definitionsTargetRoute === 'purchase-products.index' && request()->routeIs('purchase-products.*')) activeTab = 'definitions'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'definitions' })) @else window.location.href = '{{ route($definitionsTargetRoute) }}' @endif"
                        :class="activeTab === 'definitions' ? 'active' : ''"
                        class="aftab-tab-btn">
                    Definitions
                </button>
            @endif

            <!-- Main Menu Tab -->
            @if ($showMainMenuTab)
                <button type="button"
                        @click="@if ($mainMenuTargetRoute && request()->routeIs($mainMenuTargetRoute)) activeTab = 'main-menu'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'main-menu' })) @elseif ($mainMenuTargetRoute) window.location.href = '{{ route($mainMenuTargetRoute) }}' @else activeTab = 'main-menu'; window.dispatchEvent(new CustomEvent('header-tab-changed', { detail: 'main-menu' })) @endif"
                        :class="activeTab === 'main-menu' ? 'active' : ''"
                        class="aftab-tab-btn">
                    Main Menu
                </button>
            @endif
        </div>

        <div class="text-[11px] text-slate-200 font-medium pb-1 pr-2 hidden sm:block">
            Date: <strong class="text-white">{{ now()->format('l, F d, Y') }}</strong>
        </div>
    </div>

    <!-- 3. Ribbon Action Toolbar (Light Gray Strip) -->
    <div class="aftab-ribbon-bar border-b px-3 py-1 flex items-stretch gap-2 select-none">
        <!-- USERS TAB ACTIONS -->
        @if ($showUsersTab)
            <div x-show="activeTab === 'users'" class="flex items-stretch gap-2">
                <div class="ribbon-group">
                    <div class="ribbon-group-items">
                        @if ($hasInlineModals)
                            <button type="button"
                                    @click="activeAction = 'users'; window.dispatchEvent(new CustomEvent('open-users-modal'))"
                                    :class="activeAction === 'users' ? 'ribbon-action-active' : ''"
                                    class="ribbon-action-btn group border-0 cursor-pointer"
                                    title="Add New">
                                <span class="ribbon-icon-box border-cyan-400 text-cyan-600 dark:text-cyan-400 group-hover:bg-cyan-50">
                                    <i class="fas fa-user-plus text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Add New</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard.index', ['open' => 'users']) }}"
                               class="ribbon-action-btn group text-decoration-none"
                               title="Add New">
                                <span class="ribbon-icon-box border-cyan-400 text-cyan-600 dark:text-cyan-400 group-hover:bg-cyan-50">
                                    <i class="fas fa-user-plus text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Add New</span>
                            </a>
                        @endif
                    </div>
                    <div class="ribbon-group-title">Users</div>
                </div>
            </div>
        @endif

        <!-- DEFINITIONS TAB ACTIONS (Matches Reference Images 1 & 2) -->
        @if ($showDefinitionsTab)
            <div x-show="activeTab === 'definitions'" class="flex items-stretch gap-1" style="display: none;">
                @if ($hasModule('Add New Customers'))
                    <div class="ribbon-group">
                        <div class="ribbon-group-items">
                            <a href="{{ route('accounts.index') }}"
                               class="ribbon-action-btn {{ request()->routeIs('accounts.index') || (request()->routeIs('accounts.*') && !request()->routeIs('accounts.deactive')) ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Add Accounts">
                                <span class="ribbon-icon-box border-sky-400 text-sky-600 dark:text-sky-400">
                                    <i class="fas fa-users text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Add Accounts</span>
                            </a>

                            <a href="{{ route('accounts.deactive') }}"
                               class="ribbon-action-btn {{ request()->routeIs('accounts.deactive') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Deactive Account">
                                <span class="ribbon-icon-box border-amber-500 text-amber-700 dark:text-amber-400">
                                    <i class="fas fa-ban text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Deactive Account</span>
                            </a>
                        </div>
                        <div class="ribbon-group-title">Accounts</div>
                    </div>
                @endif

                @if ($hasModule('Add New Product'))
                    <div class="ribbon-group">
                        <div class="ribbon-group-items">
                            <a href="{{ route('products.index') }}"
                               class="ribbon-action-btn {{ request()->routeIs('products.index') || (request()->routeIs('products.*') && !request()->routeIs('products.deactive')) ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Add Product">
                                <span class="ribbon-icon-box border-blue-500 text-blue-700 dark:text-blue-400">
                                    <i class="fas fa-plus text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Add Product</span>
                            </a>

                            <a href="{{ route('products.deactive') }}"
                               class="ribbon-action-btn {{ request()->routeIs('products.deactive') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Deactive Product">
                                <span class="ribbon-icon-box border-amber-500 text-amber-700 dark:text-amber-400">
                                    <i class="fas fa-ban text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Deactive Product</span>
                            </a>

                            {{-- <button type="button" class="ribbon-action-btn group border-0 cursor-pointer" title="Send SMS">
                                <span class="ribbon-icon-box border-indigo-400 text-indigo-700 dark:text-indigo-400">
                                    <i class="fas fa-comment-sms text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Send SMS</span>
                            </button>

                            <button type="button" class="ribbon-action-btn group border-0 cursor-pointer" title="SMS Status">
                                <span class="ribbon-icon-box border-emerald-500 text-emerald-600 dark:text-emerald-400">
                                    <i class="fas fa-envelope-open-text text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">SMS Status</span>
                            </button> --}}
                        </div>
                        <div class="ribbon-group-title">Products</div>
                    </div>
                @endif

                @if ($hasModule('Add New Purchase Product'))
                    <div class="ribbon-group">
                        <div class="ribbon-group-items">
                            <a href="{{ route('purchase-products.index') }}"
                               class="ribbon-action-btn {{ request()->routeIs('purchase-products.*') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Purchase Product">
                                <span class="ribbon-icon-box border-emerald-500 text-emerald-600 dark:text-emerald-400">
                                    <i class="fas fa-cart-plus text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Purchase Product</span>
                            </a>
                        </div>
                        <div class="ribbon-group-title">Purchase</div>
                    </div>
                @endif

            @if ($isSuperAdmin || (auth()->check() && auth()->user()->can('view role')))
                <div class="ribbon-group">
                    <div class="ribbon-group-items">
                        @can('view role')
                            <a href="{{ route('roles.index') }}"
                               class="ribbon-action-btn {{ request()->routeIs('roles.*') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Roles & Permissions">
                                <span class="ribbon-icon-box border-purple-400 text-purple-600 dark:text-purple-400">
                                    <i class="fas fa-shield-halved text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Roles &amp; Permissions</span>
                            </a>

                            <a href="{{ route('show.assign.role.form') }}"
                               class="ribbon-action-btn {{ request()->routeIs('show.assign.role.form') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                               title="Assign Role">
                                <span class="ribbon-icon-box border-indigo-400 text-indigo-600 dark:text-indigo-400">
                                    <i class="fas fa-user-shield text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Assign Role</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endif
            </div>
        @endif

        <!-- MAIN MENU TAB ACTIONS -->
        @if ($showMainMenuTab)
        <div x-show="activeTab === 'main-menu'" class="flex items-stretch gap-1" style="display: none;">
            <!-- Group 1: Sale Invoices -->
            @if ($showSalesGroup)
            <div class="ribbon-group">
                <div class="ribbon-group-items">
                    @if ($hasModule('Sale Invoice'))
                        <a href="{{ route('sale-invoices.create') }}"
                           class="ribbon-action-btn {{ request()->routeIs('sale-invoices.*') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                           title="Sale Invoice">
                            <span class="ribbon-icon-box border-sky-400 text-sky-600 dark:text-sky-400">
                                <i class="fas fa-file-invoice-dollar text-xs"></i>
                            </span>
                            <span class="ribbon-btn-label">Sale Invoice</span>
                        </a>
                    @endif

                    @if ($hasModule('Retail Invoice'))
                        <a href="{{ route('retail-invoices.create') }}"
                           class="ribbon-action-btn {{ request()->routeIs('retail-invoices.*') ? 'ribbon-action-active' : '' }} group text-decoration-none"
                           title="Retail Invoice">
                            <span class="ribbon-icon-box border-blue-400 text-blue-600 dark:text-blue-400">
                                <i class="fas fa-cash-register text-xs"></i>
                            </span>
                            <span class="ribbon-btn-label">Retail Invoice</span>
                        </a>
                    @endif

                    @if ($hasModule('Payment Voucher'))
                        <div class="relative" x-data="{ pvOpen: false }" @click.outside="pvOpen = false">
                            <button type="button"
                                    @click="pvOpen = !pvOpen"
                                    class="ribbon-action-btn {{ request()->routeIs('payment-vouchers.*') || request()->routeIs('receipt-vouchers.*') ? 'ribbon-action-active' : '' }} group border-0 cursor-pointer"
                                    title="Payment Voucher">
                                <span class="ribbon-icon-box border-amber-400 text-amber-600 dark:text-amber-400">
                                    <i class="fas fa-coins text-xs"></i>
                                </span>
                                <span class="ribbon-btn-label">Payment Voucher <i class="fas fa-caret-down text-[9px] ml-0.5"></i></span>
                            </button>

                            <div x-show="pvOpen" x-cloak
                                 class="absolute left-0 top-full mt-0.5 w-48 bg-white border border-slate-400 shadow-lg z-50 py-0.5 text-[11px] text-slate-800">
                                {{-- <button type="button"
                                        @click="pvOpen = false"
                                        class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 cursor-pointer">
                                    <span class="w-3 inline-block"></span>
                                    <span>Combined Payment Voucher</span>
                                </button> --}}
                                {{-- <a href="{{ route('payment-vouchers.create') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('payment-vouchers.*') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-amber-600 w-3 {{ request()->routeIs('payment-vouchers.*') ? '' : 'opacity-0' }}"></i>
                                    <span>Single Payment Voucher</span>
                                </a> --}}
                                <a href="{{ route('receipt-vouchers.create') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('receipt-vouchers.*') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-amber-600 w-3 {{ request()->routeIs('receipt-vouchers.*') ? '' : 'opacity-0' }}"></i>
                                    <span>Payment Voucher</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="ribbon-group-title">Sale Invoices</div>
            </div>
            @endif

            <!-- Group 2: Stock -->
            @if ($hasModule('Stock Management'))
            <div class="ribbon-group">
                <div class="ribbon-group-items">
                    <a href="{{ route('stock-out.index') }}"
                       class="ribbon-action-btn group text-decoration-none {{ (request()->routeIs('stock-out.index') || request()->routeIs('products.stock-out.*')) && request()->query('tab') !== 'history' ? 'ribbon-action-active' : '' }}"
                       title="Stock OUT">
                        <span class="ribbon-icon-box border-emerald-400 text-emerald-600 dark:text-emerald-400">
                            <i class="fas fa-dolly text-xs"></i>
                        </span>
                        <span class="ribbon-btn-label">Stock OUT</span>
                    </a>

                    <div class="relative" x-data="{ stockHistoryOpen: false }" @click.outside="stockHistoryOpen = false">
                        <button type="button" @click="stockHistoryOpen = !stockHistoryOpen"
                                class="ribbon-action-btn group border-0 cursor-pointer {{ request()->routeIs('products.history') || request()->routeIs('stock-in-history.*') || ((request()->routeIs('stock-out.index') || request()->routeIs('products.stock-out.*')) && request()->query('tab') === 'history') ? 'ribbon-action-active' : '' }}"
                                title="Stock History">
                            <span class="ribbon-icon-box border-orange-400 text-orange-600 dark:text-orange-400"><i class="fas fa-box-open text-xs"></i></span>
                            <span class="ribbon-btn-label">Stock History <i class="fas fa-caret-down text-[9px] ml-0.5"></i></span>
                        </button>
                        <div x-show="stockHistoryOpen" x-cloak class="absolute left-0 top-full mt-0.5 w-48 bg-white border border-slate-400 shadow-lg z-50 py-0.5 text-[11px] text-slate-800">
                            <a href="{{ route('stock-in-history.index') }}" class="block px-3 py-1.5 hover:bg-amber-100 text-slate-800 no-underline {{ request()->routeIs('stock-in-history.*') ? 'bg-amber-50 font-semibold' : '' }}">Stock In</a>
                            <a href="{{ route('stock-out.index', ['tab' => 'history', 'type' => 'out']) }}" class="block px-3 py-1.5 hover:bg-amber-100 text-slate-800 no-underline">Stock Out</a>
                            <a href="{{ route('products.history') }}" class="block px-3 py-1.5 hover:bg-amber-100 text-slate-800 no-underline {{ request()->routeIs('products.history') ? 'bg-amber-50 font-semibold' : '' }}">Product History</a>
                        </div>
                    </div>
                </div>
                <div class="ribbon-group-title">Stock</div>
            </div>
            @endif

            <!-- Group 3: Reports -->
            @if ($showReportsGroup)
            <div class="ribbon-group">
                <div class="ribbon-group-items">
                    <div class="relative" x-data="{ rptOpen: false }" @click.outside="rptOpen = false">
                        <button type="button"
                                @click="rptOpen = !rptOpen"
                                class="ribbon-action-btn {{ request()->routeIs('reports.*') ? 'ribbon-action-active' : '' }} group border-0 cursor-pointer"
                                title="Reports">
                            <span class="ribbon-icon-box border-cyan-400 text-cyan-600 dark:text-cyan-400">
                                <i class="fas fa-chart-bar text-xs"></i>
                            </span>
                            <span class="ribbon-btn-label">Reports <i class="fas fa-caret-down text-[9px] ml-0.5"></i></span>
                        </button>

                        <div x-show="rptOpen" x-cloak
                             class="absolute left-0 top-full mt-0.5 w-52 bg-white border border-slate-400 shadow-lg z-50 py-0.5 text-[11px] text-slate-800">
                            @if ($hasModule('Invoice / Voucher Preview'))
                                <a href="{{ route('reports.invoice-preview') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.invoice-preview') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.invoice-preview') ? '' : 'opacity-0' }}"></i>
                                    <span>Invoice Preview Report</span>
                                </a>
                            @endif
                            @if ($hasModule('Ledger Report'))
                                <a href="{{ route('reports.ledger') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.ledger') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.ledger') ? '' : 'opacity-0' }}"></i>
                                    <span>Ledger Report</span>
                                </a>
                            @endif
                            @if ($hasModule('Debitors Report'))
                                <a href="{{ route('reports.debtor') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.debtor') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.debtor') ? '' : 'opacity-0' }}"></i>
                                    <span>Debitors Report</span>
                                </a>
                            @endif
                            @if ($hasModule('E Day Book Report'))
                                <a href="{{ route('reports.day-book') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.day-book') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.day-book') ? '' : 'opacity-0' }}"></i>
                                    <span>Day Book Report</span>
                                </a>
                            @endif
                            @if ($hasModule('CBM Report'))
                                <a href="{{ route('reports.cbm') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.cbm') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.cbm') ? '' : 'opacity-0' }}"></i>
                                    <span>CBM Report</span>
                                </a>
                            @endif
                            @if ($hasModule('Retail Sale Report'))
                                <a href="{{ route('reports.retail-sale') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.retail-sale') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.retail-sale') ? '' : 'opacity-0' }}"></i>
                                    <span>Retail Sale Report</span>
                                </a>
                            @endif
                            @if ($hasModule('Purchase History'))
                                <a href="{{ route('reports.purchase-history') }}"
                                   class="w-full text-left px-3 py-1.5 hover:bg-amber-100 flex items-center gap-2 text-decoration-none text-slate-800 {{ request()->routeIs('reports.purchase-history*') ? 'bg-amber-50 font-semibold' : '' }}">
                                    <i class="fas fa-check text-[10px] text-slate-700 w-3 {{ request()->routeIs('reports.purchase-history*') ? '' : 'opacity-0' }}"></i>
                                    <span>Purchase History</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="ribbon-group-title">Reports</div>
            </div>
            @endif
        </div>
        @endif
    </div>
</header>
