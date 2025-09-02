<nav x-data="{ open: false }" class="bkk-navbar sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-6">
        <div class="flex justify-between h-16">
            <div class="flex items-center flex-1">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="bkk-logo-container">
                        <img src="{{ asset('images/logo-bkk-png-21.png') }}" alt="BKK Jawa Tengah" class="h-10 w-auto mr-2">
                        <div class="bkk-brand-text">
                            <div class="bkk-brand-main">BANK BKK</div>
                            <div class="bkk-brand-sub">PT BPR BKK PURWODADI (Perseroda)</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-4 md:flex">
                    <a href="{{ route('dashboard') }}" class="bkk-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="lg:hidden">🏠</span>
                        <span class="hidden lg:inline">🏠 Dashboard</span>
                    </a>
                    <a href="{{ route('legal-cases.index') }}" class="bkk-nav-link {{ request()->routeIs('legal-cases.*') ? 'active' : '' }}">
                        <span class="lg:hidden">⚖️</span>
                        <span class="hidden lg:inline">⚖️ Kasus Hukum</span>
                    </a>
                    <a href="{{ route('perikatan.index') }}" class="bkk-nav-link {{ request()->routeIs('perikatan.*') ? 'active' : '' }}">
                        <span class="lg:hidden">📄</span>
                        <span class="hidden lg:inline">📄 Perikatan</span>
                    </a>
                    @if(in_array(auth()->user()->role, ['admin', 'manager']))
                        <a href="{{ route('case-types.index') }}" class="bkk-nav-link {{ request()->routeIs('case-types.*') ? 'active' : '' }}">
                            <span class="lg:hidden">📋</span>
                            <span class="hidden lg:inline">📋 Jenis</span>
                            <span class="hidden xl:inline">Sengketa</span>
                        </a>
                    @endif
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('users.index') }}" class="bkk-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <span class="lg:hidden">👥</span>
                            <span class="hidden lg:inline">👥 Pengguna</span>
                        </a>
                        <a href="{{ route('admin.database.index') }}" class="bkk-nav-link {{ request()->routeIs('admin.database.*') ? 'active' : '' }}">
                            <span class="lg:hidden">🛠️</span>
                            <span class="hidden lg:inline">🛠️ Database</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Logout Button -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 flex-shrink-0">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bkk-nav-link">
                        🚪 Logout
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-yellow-300 hover:bg-blue-800 focus:outline-none focus:bg-blue-800 focus:text-yellow-300 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bkk-mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="bkk-mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }} block">
                🏠 Dashboard
            </a>
            <a href="{{ route('legal-cases.index') }}" class="bkk-mobile-link {{ request()->routeIs('legal-cases.*') ? 'active' : '' }} block">
                ⚖️ Kasus Hukum
            </a>
            <a href="{{ route('perikatan.index') }}" class="bkk-mobile-link {{ request()->routeIs('perikatan.*') ? 'active' : '' }} block">
                📄 Perikatan
            </a>
            @if(in_array(auth()->user()->role, ['admin', 'manager']))
                <a href="{{ route('case-types.index') }}" class="bkk-mobile-link {{ request()->routeIs('case-types.*') ? 'active' : '' }} block">
                    📋 Jenis Sengketa
                </a>
            @endif
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="bkk-mobile-link {{ request()->routeIs('users.*') ? 'active' : '' }} block">
                    👥 Pengguna
                </a>
                <a href="{{ route('admin.database.index') }}" class="bkk-mobile-link {{ request()->routeIs('admin.database.*') ? 'active' : '' }} block">
                    🛠️ Database
                </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-yellow-400">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-yellow-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
