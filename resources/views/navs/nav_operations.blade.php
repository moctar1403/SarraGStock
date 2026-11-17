<div class="flex justify-center w-full py-2">
    <div class="flex flex-wrap justify-center p-1 gap-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        @can('view operations')
            {{-- Opérations de Trésorerie --}}
            <a href="{{ route('operation.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('operation.index') 
                         ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                {{ __('Opérations') }}
            </a>

            {{-- Historique des Opérations (Liste) --}}
            <a href="{{ route('operation.index') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('operation.index') 
                         ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                {{ __('Historique') }}
            </a>

            {{-- Traces (Journal de sécurité) --}}
            <a href="{{ route('stats.traces') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('stats.traces*') 
                         ? 'bg-white text-rose-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ __('Traces') }}
            </a>

            {{-- Sauvegarde et Restauration --}}
            <a href="{{ route('operation.sauvegarde_restauration') }}" 
               class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                      {{ request()->routeIs('operation.sauvegarde_restauration') 
                         ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                         : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4zm0 5c0 2.21 3.582 4 8 4s8-1.79 8-4"></path>
                </svg>
                {{ __('Sauvegarde') }}
            </a>
        @endcan

    </div>
</div>