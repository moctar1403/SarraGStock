<div class="flex justify-center w-full py-2">
    <div class="flex p-1 space-x-1 rtl:space-x-reverse bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        {{-- Onglet Clients --}}
        @can('view client')
            <a href="{{ route('tiers.clients.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('tiers.clients.*') 
                         ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                {{ __('Clients') }}
            </a>
        @endcan

        {{-- Onglet Fournisseurs --}}
        @can('view fournisseur')
            <a href="{{ route('tiers.fournisseurs.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('tiers.fournisseurs.*') 
                         ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
                {{ __('Fournisseurs') }}
            </a>
        @endcan

    </div>
</div>