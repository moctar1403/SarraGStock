<div
    x-data="{ open: false, message: '' }"
    x-on:open-suspend-modal.window="
        open = true;
        message = $event.detail.message;
    "
    x-on:close-suspend-modal.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <div class="bg-white p-6 rounded shadow-lg w-96">
        <div class="flex items-center justify-center mb-4 text-orange-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        
        <h2 class="text-lg font-bold text-center mb-4" x-text="message"></h2>
        <p class="text-sm text-gray-500 text-center mb-6">{{ __('L\'utilisateur ne pourra plus se connecter mais ses données seront conservées.') }}</p>

        <div class="flex justify-center gap-4">
            <button
                type="button"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded transition"
                @click="open = false">
                {{ __('Annuler') }}
            </button>

            <button
                type="button"
                wire:click="deactivate"
                @click="open = false"
                class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded transition font-bold">
                {{ __('Suspendre') }}
            </button>
        </div>
    </div>
</div>