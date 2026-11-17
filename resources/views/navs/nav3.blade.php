<div class="flex justify-center w-full py-2">
    <div class="flex p-1 space-x-1 bg-gray-200/50 rounded-lg w-fit border border-gray-200 shadow-inner">
        
        {{-- Bouton Français --}}
        <a href="{{ route('lang', 'fr') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ app()->getLocale() == 'fr' 
                     ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
            </svg>
            {{ __('Français') }}
        </a>

        {{-- Bouton Arabe --}}
        <a href="{{ route('lang', 'ar') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 ease-in-out
                  {{ app()->getLocale() == 'ar' 
                     ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black ring-opacity-5' 
                     : 'text-gray-600 hover:text-gray-900 hover:bg-gray-200/50' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
            </svg>
            {{ __('Arabe') }}
        </a>

    </div>
</div>