<div
    x-data="{ open: false, message: '', url: '' }"
    x-on:open-reset-modal.window="
        open = true;
        message = $event.detail.message;
        url = $event.detail.url;
    "
    x-on:close-reset-modal.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <div class="bg-white p-6 rounded shadow-lg w-96">
        <div class="flex items-center justify-center mb-4 text-orange-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
        </div>
        
        <h2 class="text-lg font-bold text-center mb-4" x-text="message"></h2>
        <p class="text-sm text-gray-500 text-center mb-6">{{ __('Cette action est irréversible.') }}</p>

        <div class="flex justify-center gap-4">
            <button
                type="button"
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded transition"
                @click="open = false">
                {{ __('Annuler') }}
            </button>

            <a :href="url"
               class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded transition font-bold">
                {{ __('Réinitialiser') }}
            </a>
        </div>
    </div>
</div>