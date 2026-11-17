<div class="flex p-1 space-x-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
    
    {{-- Onglet Articles de Stock --}}
    @can('view article')
        <a href="{{ route('articles.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('articles.index') || (request()->routeIs('articles.*') && !request()->routeIs('articles.hors_stock.*')) 
                     ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            {{ __('Articles de Stock') }}
        </a>
    @endcan

    {{-- Onglet Articles Hors Stock --}}
    @can('view article')
        <a href="{{ route('articles.hors_stock.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ request()->routeIs('articles.hors_stock.*') 
                     ? 'bg-white text-orange-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            {{ __('Hors Stock') }}
        </a>
    @endcan

</div>