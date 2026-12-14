<div class="sticky top-0 z-40 px-3 pt-3 sm:px-4">
<nav
    x-data="{ open: false, scrolled: false, dark: document.documentElement.classList.contains('dark') }"
    @scroll.window="scrolled = window.scrollY > 24"
    :class="scrolled ? 'shadow-soft' : ''"
    class="mx-auto max-w-6xl rounded-2xl border border-gray-200 bg-gray-50/80 backdrop-blur-xl transition-shadow duration-300 dark:border-slate-700 dark:bg-slate-900/80"
>
    <!-- Primary Navigation Menu -->
    <div class="px-4 sm:px-5">
        <div class="flex justify-between h-14">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-8 w-8" />
                        <span class="font-display text-xl text-gray-900 hidden sm:inline dark:text-slate-100">RutaJoven SV</span>
                    </a>
                </div>

                @php
                    $tools = array_values(array_filter([
                        ['compare.index', 'âš–ï¸', 'Comparador', 'Pon carreras lado a lado', true],
                        ['cost-simulator.show', 'ðŸ’°', 'Simulador de costos', 'Calcula cuÃ¡nto te costarÃ­a estudiar', auth()->check()],
                        ['calendar.index', 'ðŸ“…', 'Calendario', 'Fechas de admisiÃ³n y becas', true],
                    ], fn ($i) => $i[4]));
                    $toolsActive = request()->routeIs('compare.*', 'cost-simulator.*', 'calendar.*');
                    $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
                @endphp

                <!-- Navigation Links -->
                <div class="hidden items-center gap-0.5 lg:ms-6 lg:flex">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endauth
                    <x-nav-link :href="route('careers.index')" :active="request()->routeIs('careers.*')">
                        {{ __('Carreras') }}
                    </x-nav-link>
                    <x-nav-link :href="route('institutions.index')" :active="request()->routeIs('institutions.*')">
                        {{ __('Instituciones') }}
                    </x-nav-link>
                    @auth
                        <x-nav-link :href="route('my-route.show')" :active="request()->routeIs('my-route.*')">
                            {{ __('Mi Ruta') }}
                        </x-nav-link>
                    @endauth

                    <x-dropdown align="left" width="w-72">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition duration-150 focus:outline-none {{ $toolsActive ? 'bg-gray-200/70 text-gray-900 dark:bg-slate-800 dark:text-slate-100' : 'text-gray-500 hover:bg-gray-200/50 hover:text-gray-900 dark:text-slate-400 dark:hover:bg-slate-800/70 dark:hover:text-slate-100' }}">
                                {{ __('Herramientas') }}
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @foreach ($tools as [$toolRoute, $icon, $title, $desc])
                                <a href="{{ route($toolRoute) }}" class="flex items-center gap-3 px-3 py-2.5 transition hover:bg-emerald-50 dark:hover:bg-slate-700/60 {{ request()->routeIs(explode('.', $toolRoute)[0].'.*') ? 'bg-emerald-50/70 dark:bg-slate-700/40' : '' }}">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg ring-1 ring-emerald-100 dark:bg-emerald-950/40 dark:ring-emerald-900">{{ $icon }}</span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-gray-900 dark:text-slate-100">{{ $title }}</span>
                                        <span class="block truncate text-xs text-gray-500 dark:text-slate-400">{{ $desc }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden lg:flex lg:items-center lg:ms-4 lg:gap-1">
                <a href="{{ route('search.index') }}" aria-label="Buscar" title="Buscar carreras e instituciones" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-gray-600 transition hover:bg-gray-200/60 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100 {{ request()->routeIs('search.*') ? 'bg-gray-200/70 dark:bg-slate-800' : '' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" /></svg>
                </a>
                <x-theme-toggle />

                @if ($isAdmin)
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                        {{ __('Admin') }}
                    </x-nav-link>
                @endif

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-xl text-gray-600 hover:bg-gray-200/60 hover:text-gray-900 focus:outline-none transition duration-150 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100">
                                <div class="max-w-[8rem] truncate">{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('interest-profile.show')">
                                {{ __('Mi perfil de intereses') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('favorites.index')">

                                {{ __('Mis favoritos') }}

                            </x-dropdown-link>

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Mi perfil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Cerrar sesiÃ³n') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-2 text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-slate-400 dark:hover:text-slate-100">{{ __('Iniciar sesiÃ³n') }}</a>
                        <a href="{{ route('register') }}" class="btn-primary !py-2">{{ __('Crear cuenta') }}</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center gap-1 lg:hidden">
                <x-theme-toggle />

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-500 hover:text-gray-700 hover:bg-gray-200/60 focus:outline-none transition duration-150 ease-in-out dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800 dark:focus:bg-slate-800">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden px-2 pb-2">
        <div class="pt-1 pb-3 space-y-1">
            <p class="px-4 pt-2 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-slate-500">{{ __('Explorar') }}</p>
            <x-responsive-nav-link :href="route('careers.index')" :active="request()->routeIs('careers.*')">
                {{ __('Carreras') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('institutions.index')" :active="request()->routeIs('institutions.*')">
                {{ __('Instituciones') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('search.index')" :active="request()->routeIs('search.*')">
                {{ __('Buscar') }}
            </x-responsive-nav-link>

            <p class="px-4 pt-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-slate-500">{{ __('Herramientas') }}</p>
            @foreach ($tools as [$toolRoute, $icon, $title])
                <x-responsive-nav-link :href="route($toolRoute)" :active="request()->routeIs(explode('.', $toolRoute)[0].'.*')">
                    {{ $title }}
                </x-responsive-nav-link>
            @endforeach

            @auth
                <p class="px-4 pt-3 text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-slate-500">{{ __('Mi espacio') }}</p>
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('my-route.show')" :active="request()->routeIs('my-route.*')">
                    {{ __('Mi Ruta') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('interest-profile.show')" :active="request()->routeIs('interest-profile.*')">{{ __('Mi perfil de intereses') }}</x-responsive-nav-link>
                @if ($isAdmin)
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                        {{ __('Administrador') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-slate-700">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500 dark:text-slate-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('favorites.index')">

                        {{ __('Mis favoritos') }}

                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Mi perfil') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Cerrar sesiÃ³n') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">{{ __('Iniciar sesiÃ³n') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">{{ __('Crear cuenta') }}</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>
</div>
