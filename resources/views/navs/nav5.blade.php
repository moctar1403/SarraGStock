<div class="flex justify-center w-full py-2">
    <div class="flex flex-wrap p-1 space-x-1 rtl:space-x-reverse bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        {{-- Entrées des Articles --}}
        @can('view entree')
            <a href="{{ route('entrees.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('entrees.*') 
                         ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                {{ __('Entrées des Articles') }}
            </a>
        @endcan

        {{-- Sorties des Articles --}}
        @can('view sortie')
            <a href="{{ route('sorties.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('sorties.*') 
                         ? 'bg-white text-orange-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ __('Sorties des Articles') }}
            </a>
        @endcan

        {{-- Détailler un article --}}
        @can('view darticle')
            <a href="{{ route('darticles.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('darticles.*') 
                         ? 'bg-white text-purple-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                {{ __('Détailler un article') }}
            </a>
        @endcan

        {{-- Inventaire de stock --}}
        @can('view article')
            <a href="{{ route('articles.inventaire') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('articles.inventaire') 
                         ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                {{ __('Inventaire de stock') }}
            </a>
        @endcan

        {{-- Charges --}}
        @can('view charges')
            <a href="{{ route('charges.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('charges.*') 
                         ? 'bg-white text-rose-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ __('Charges') }}
            </a>
        @endcan

    </div>
</div>