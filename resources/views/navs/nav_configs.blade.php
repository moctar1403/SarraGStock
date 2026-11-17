<div class="flex justify-center w-full py-2">
    <div class="flex flex-wrap justify-center p-1 gap-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        {{-- Utilisateurs --}}
        @can('view user')
            <a href="{{ route('users.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('users.*') 
                         ? 'bg-white text-gray-800 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                {{ __('Utilisateurs') }}
            </a>
        @endcan

        {{-- Rôles --}}
        @can('view role')
            <a href="{{ route('roles.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('roles.*') 
                         ? 'bg-white text-orange-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                {{ __('Rôles') }}
            </a>
        @endcan

        {{-- Permissions --}}
        @can('view permission')
            <a href="{{ route('permissions.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('permissions.*') 
                         ? 'bg-white text-teal-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
                {{ __('Permissions') }}
            </a>
        @endcan

        {{-- Société --}}
        @can('view societe')
            <a href="{{ route('configs.societe.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('configs.societe.*') 
                         ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                {{ __('Société') }}
            </a>
        @endcan

        {{-- Monnaie --}}
        @can('view monnaie')
            <a href="{{ route('configs.monnaie') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('configs.monnaie*') 
                         ? 'bg-white text-amber-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ __('Monnaie') }}
            </a>
        @endcan

        {{-- Unités --}}
        @can('view unite')
            <a href="{{ route('configs.unite') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('configs.unite') 
                         ? 'bg-white text-purple-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                </svg>
                {{ __('Unités') }}
            </a>
        @endcan

        {{-- Catégories --}}
        @can('view category')
            <a href="{{ route('configs.categories') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('configs.categories') 
                         ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                {{ __('Catégories') }}
            </a>
        @endcan

        {{-- Méthodes de paiement --}}
        @can('view methode')
            <a href="{{ route('methodes.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('methodes.*') 
                         ? 'bg-white text-cyan-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                {{ __('Méthodes') }}
            </a>
        @endcan

        {{-- Stock --}}
        @can('view stock')
            <a href="{{ route('configs.stock') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('configs.stock') 
                         ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                {{ __('Stock') }}
            </a>
        @endcan

    </div>
</div>