{{-- Vérification des permissions --}}
<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            {{-- PARTIE GAUCHE : Logo et Liens (Desktop) --}}
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        @php
                            $societeInfo = add_image_societe();
                        @endphp
                        @if ($societeInfo[1] && isset($societeInfo[2]))
                            <img src="{{ asset($societeInfo[2]->soc_logo) }}" 
                                 class="max-w-[50px] max-h-[50px] object-contain" 
                                 alt="{{ __('Logo société') }}">
                        @endif
                    </a>
                </div>

                <!-- Navigation Links - Desktop -->
                <div class="hidden lg:flex lg:items-center lg:ms-6 space-x-1 rtl:space-x-reverse">
                    
                    @can('view dashboard')
                        <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endcan

                    @can('menu ventes')
                        <x-nav-link :href="route('caisse.ventes_hors_stock')" :active="request()->routeIs('caisse.ventes_hors_stock')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('caisse.ventes_hors_stock') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Ventes') }}
                        </x-nav-link>
                    @endcan

                    @can('menu ventes')
                        <x-nav-link href="{{ route('factures.index') }}" :active="request()->routeIs('factures.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('factures.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Factures') }}
                        </x-nav-link>
                    @endcan

                    <x-nav-link :href="route('caisse.liste')" :active="request()->routeIs('caisse.*') || request()->routeIs('pos.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('caisse.*') || request()->routeIs('pos.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        {{ __('Caisse') }}
                    </x-nav-link>

                    @can('menu articles')
                        <x-nav-link href="{{ route('articles.index') }}" :active="request()->routeIs('articles.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('articles.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Articles') }}
                        </x-nav-link>
                    @endcan

                    @can('menu articles')
                        <x-nav-link href="{{ route('entrees.index') }}" :active="request()->routeIs('entrees.index')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('entrees.index') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Stock') }}
                        </x-nav-link>
                    @endcan

                    @can('menu tiers')
                        <x-nav-link href="{{ route('tiers.clients.index') }}" :active="request()->routeIs('tiers.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('tiers.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Tiers') }}
                        </x-nav-link>
                    @endcan
                    
                    @can('menu configurations')
                        <x-nav-link href="{{ route('configs.index') }}" :active="request()->routeIs('configs.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('configs.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Configurations') }}
                        </x-nav-link>
                    @endcan

                    @can('menu operations')
                        <x-nav-link href="{{ route('operation.index') }}" :active="request()->routeIs('operation.*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('operation.*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                            {{ __('Opérations') }}
                        </x-nav-link>
                    @endcan

                    <x-nav-link :href="route('documentation')" :active="request()->routeIs('documentation*')" class="px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('documentation*') ? 'bg-cyan-600 text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        {{ __('📚 Manuel') }}
                    </x-nav-link>
                    
                    {{-- Menu Langue & Contact (Dropdown) --}}
                    <div class="relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                    <span class="me-2">🌐 {{ __('Langue') }}</span>
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- Liens de langue --}}
                                @if (app()->getLocale() == 'fr')
                                    <x-dropdown-link href="{{ route('lang', 'ar') }}">
                                        العربية
                                    </x-dropdown-link>
                                @else
                                    <x-dropdown-link href="{{ route('lang', 'fr') }}">
                                        Français
                                    </x-dropdown-link>
                                @endif
                                
                                <div class="border-t border-gray-200 my-1"></div>
                                
                                {{-- Lien Contact --}}
                                <x-dropdown-link href="{{ route('documentation.show', 'contact') }}">
                                    {{ __('Contact') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </div>

            {{-- PARTIE DROITE : User Dropdown (Desktop) --}}
            <div class="hidden sm:flex sm:items-center">
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <span class="inline-flex rounded-md">
                                <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition">
                                    {{ Auth::user()->name }}
                                    <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </span>
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Gérer le compte') }}
                            </div>
                            <div class="border-t border-gray-200"></div>
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200 bg-white">
        <div class="pt-2 pb-3 space-y-1">
            @can('view dashboard')
                <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu ventes')
                <x-responsive-nav-link href="{{ route('caisse.ventes_hors_stock') }}" :active="request()->routeIs('caisse.ventes_hors_stock')">
                    {{ __('Ventes') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu ventes')
                <x-responsive-nav-link href="{{ route('factures.index') }}" :active="request()->routeIs('factures.*')">
                    {{ __('Factures') }}
                </x-responsive-nav-link>
            @endcan
            <x-responsive-nav-link href="{{ route('caisse.liste') }}" :active="request()->routeIs('caisse.*') || request()->routeIs('pos.*')">
                {{ __('Caisse') }}
            </x-responsive-nav-link>
            @can('menu articles')
                <x-responsive-nav-link href="{{ route('articles.index') }}" :active="request()->routeIs('articles.*')">
                    {{ __('Articles') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu articles')
                <x-responsive-nav-link href="{{ route('entrees.index') }}" :active="request()->routeIs('entrees.*')">
                    {{ __('Stock') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu tiers')
                <x-responsive-nav-link href="{{ route('tiers.clients.index') }}" :active="request()->routeIs('tiers.*')">
                    {{ __('Tiers') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu configurations')
                <x-responsive-nav-link href="{{ route('configs.index') }}" :active="request()->routeIs('configs.*')">
                    {{ __('Configurations') }}
                </x-responsive-nav-link>
            @endcan
            @can('menu operations')
                <x-responsive-nav-link href="{{ route('operation.index') }}" :active="request()->routeIs('operation.*')">
                    {{ __('Opérations') }}
                </x-responsive-nav-link>
            @endcan
            <x-responsive-nav-link :href="route('documentation')" :active="request()->routeIs('documentation*')">
                {{ __('📚 Manuel') }}
            </x-responsive-nav-link>

            <div class="border-t border-gray-200 my-2"></div>
            
            {{-- Langues et Contact Mobile --}}
            @if (app()->getLocale() == 'fr')
                <x-responsive-nav-link href="{{ route('lang', 'ar') }}">
                    العربية
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link href="{{ route('lang', 'fr') }}">
                    Français
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link href="{{ route('documentation.show', 'contact') }}">
                {{ __('Contact') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive User Menu -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
                    <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>