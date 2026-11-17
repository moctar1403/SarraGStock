<div class="flex justify-center w-full py-2">
    <div class="flex p-1 space-x-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        @can('view vente')
            <a href="{{ route('factures.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('factures.index') 
                         ? 'bg-white text-amber-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ __('Factures') }}
            </a>
        @endcan

        {{-- Vous pouvez ajouter d'autres liens ici plus tard (ex: Ventes, Devis...) --}}

    </div>
</div>