<div
    x-data="{ open: false, message: '' }"
    x-on:open-activate-modal.window="
        open = true;
        message = $event.detail.message;
    "
    x-on:close-activate-modal.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <div class="bg-white p-6 rounded shadow-lg w-96">
        <div class="flex items-center justify-center mb-4 text-emerald-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        
        <h2 class="text-lg font-bold text-center mb-4" x-text="message"></h2>
        <p class="text-sm text-gray-500 text-center mb-6">{{ __('L\'utilisateur pourra à nouveau se connecter.') }}</p>

        <div class="flex justify-center gap-4">
            <button
                type="button"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded transition"
                @click="open = false">
                {{ __('Annuler') }}
            </button>

            <button
                type="button"
                wire:click="activate"
                @click="open = false"
                class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded transition font-bold">
                {{ __('Réactiver') }}
            </button>
        </div>
    </div>
</div>