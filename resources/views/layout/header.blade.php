@php
    $currentRouteTab = 'users';
    if (request()->routeIs('roles.*') || request()->is('activity-logs*') || request()->routeIs('show.assign.role.form')) {
        $currentRouteTab = 'definitions';
    }
@endphp

<header class="aftab-fixed-header" x-data="{ activeTab: '{{ $currentRouteTab }}', profileOpen: false }">
    <!-- 1. Top Windows Application Title Bar (Blue) -->
    <div class="aftab-title-bar flex items-center justify-between px-3 h-8 select-none">
        <div class="flex items-center gap-2">
            <span class="aftab-title-icon flex items-center justify-center w-4 h-4 rounded text-[11px] bg-white/20 text-white border border-white/40">
                <i class="fas fa-cubes"></i>
            </span>
            <span class="aftab-title-text font-bold text-white text-xs tracking-wide">Aftab Traders</span>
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
                        <span class="hidden sm:inline-block header-profile-name">
                            {{ auth()->user()->name }} ({{ auth()->user()->user_type ?? 'User' }})
                        </span>
                        <i class="fas fa-chevron-down header-profile-chevron"></i>
                    </button>

                    <div x-show="profileOpen" x-cloak class="header-profile-menu">
                        <button type="button" @click="profileOpen = false; window.dispatchEvent(new CustomEvent('open-profile-modal'))">
                            <i class="fas fa-user"></i><span>Profile</span>
                        </button>
                        <button type="button" @click="profileOpen = false; window.dispatchEvent(new CustomEvent('open-change-password-modal'))">
                            <i class="fas fa-key"></i><span>Update Password</span>
                        </button>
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
    <div class="aftab-tabs-bar flex items-end px-2 pt-1 h-8 select-none">
        <div class="flex items-end gap-4">
            <!-- Users Tab -->
            <button type="button" 
                    @click="activeTab = 'users'" 
                    :class="activeTab === 'users' ? 'active' : ''" 
                    class="aftab-tab-btn">
                Users
            </button>

            <!-- Definitions Tab -->
            <button type="button" 
                    @click="activeTab = 'definitions'" 
                    :class="activeTab === 'definitions' ? 'active' : ''" 
                    class="aftab-tab-btn">
                Definitions
            </button>

            <!-- Main Menu Tab -->
            <button type="button" 
                    @click="activeTab = 'main-menu'" 
                    :class="activeTab === 'main-menu' ? 'active' : ''" 
                    class="aftab-tab-btn">
                Main Menu
            </button>
        </div>
    </div>

    <!-- 3. Ribbon Action Toolbar (Light Gray Strip) -->
    <div class="aftab-ribbon-bar border-b px-3 py-1.5 flex items-center gap-2 select-none">
        <!-- USERS TAB ACTIONS (Matches Reference Image 1 & 2 exactly) -->
        <div x-show="activeTab === 'users'" class="flex items-center gap-2">
            <button type="button" 
                    @click="window.dispatchEvent(new CustomEvent('open-users-modal'))" 
                    class="ribbon-action-btn group border-0 bg-transparent cursor-pointer" 
                    title="Add New">
                <span class="ribbon-icon-box border-cyan-400 text-cyan-600 dark:text-cyan-400 group-hover:bg-cyan-50">
                    <i class="fas fa-user-plus text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Add New</span>
            </button>

            <button type="button"
                    @click="window.dispatchEvent(new CustomEvent('open-change-password-modal'))"
                    class="ribbon-action-btn group border-0 bg-transparent cursor-pointer"
                    title="Change Password">
                <span class="ribbon-icon-box border-amber-400 text-amber-600 dark:text-amber-400 group-hover:bg-amber-50">
                    <i class="fas fa-key text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Change Password</span>
            </button>
        </div>

        <!-- DEFINITIONS TAB ACTIONS -->
        <div x-show="activeTab === 'definitions'" class="flex items-center gap-2" style="display: none;">
            @can('view role')
            <a href="{{ route('roles.index') }}" class="ribbon-action-btn group text-decoration-none" title="Roles & Permissions">
                <span class="ribbon-icon-box border-purple-400 text-purple-600 dark:text-purple-400 group-hover:bg-purple-50">
                    <i class="fas fa-shield-halved text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Roles &amp; Permissions</span>
            </a>

            <a href="{{ route('show.assign.role.form') }}" class="ribbon-action-btn group text-decoration-none" title="Assign Role">
                <span class="ribbon-icon-box border-indigo-400 text-indigo-600 dark:text-indigo-400 group-hover:bg-indigo-50">
                    <i class="fas fa-user-shield text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Assign Role</span>
            </a>
            @endcan

            @if (auth()->check() && auth()->user()->user_type === 'SuperAdmin')
            <a href="{{ route('activitylog.activitylog') }}" class="ribbon-action-btn group text-decoration-none" title="Activity Logs">
                <span class="ribbon-icon-box border-rose-400 text-rose-600 dark:text-rose-400 group-hover:bg-rose-50">
                    <i class="fas fa-clock-rotate-left text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Activity Logs</span>
            </a>
            @endif
        </div>

        <!-- MAIN MENU TAB ACTIONS -->
        <div x-show="activeTab === 'main-menu'" class="flex items-center gap-2" style="display: none;">
            <a href="{{ url('dashboard') }}" class="ribbon-action-btn group text-decoration-none" title="Dashboard">
                <span class="ribbon-icon-box border-blue-400 text-blue-600 dark:text-blue-400 group-hover:bg-blue-50">
                    <i class="fas fa-gauge-high text-xs"></i>
                </span>
                <span class="ribbon-btn-label">Dashboard</span>
            </a>

            <a href="{{ url('/') }}" target="_blank" class="ribbon-action-btn group text-decoration-none" title="View Site">
                <span class="ribbon-icon-box border-teal-400 text-teal-600 dark:text-teal-400 group-hover:bg-teal-50">
                    <i class="fas fa-globe text-xs"></i>
                </span>
                <span class="ribbon-btn-label">View Site</span>
            </a>
        </div>
    </div>
</header>
