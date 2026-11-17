<div class="flex p-1 space-x-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
    
    {{-- Onglet Synthèse --}}
    @can('view dashboard3')
        <a href="{{ route('dashboard3') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dashboard3') 
                     ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            {{ __('Synthèse') }}
        </a>
    @endcan

    {{-- Onglet Journal des Ventes --}}
    @can('view dashboard4')
        <a href="{{ route('dashboard4') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dashboard4') 
                     ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            {{ __('Journal des Ventes') }}
        </a>
    @endcan

    {{-- Onglet Analyse des Articles --}}
    @can('view dashboard5')
        <a href="{{ route('dashboard5') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dashboard5') 
                     ? 'bg-white text-purple-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            {{ __('Analyse des Articles') }}
        </a>
    @endcan

    {{-- Onglet Bilan Financier --}}
    @can('view dashboard6')
        <a href="{{ route('dashboard6') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dashboard6') 
                     ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4zm0 5c0 2.21 3.582 4 8 4s8-1.79 8-4"></path>
            </svg>
            {{ __('Bilan Financier') }}
        </a>
    @endcan

    {{-- Onglet Journal Mouvements --}}
    @can('view dashboard6')
        <a href="{{ route('dashboard7') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dashboard7') 
                     ? 'bg-white text-rose-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            {{ __('Journal Mouvements') }}
        </a>
    @endcan

</div>