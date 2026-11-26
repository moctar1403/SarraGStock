<div class="p-2 bg-white shadow-sm">
    <form method="POST" wire:submit.prevent="store">
        @csrf
        @method('post')

        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Libellé article') }}" />
            <input type="text"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_lib') border-red-500 bg-red-100 @enderror"
                wire:model.live="ar_lib" name="ar_lib">
            @error('ar_lib')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Référence') }}" />
            <input type="text"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_reference') border-red-500 bg-red-100 @enderror"
                wire:model.live="ar_reference" name="ar_reference">
            @error('ar_reference')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Description') }}" />
            <input type="text"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_description') border-red-500 bg-red-100 @enderror"
                wire:model.live="ar_description" name="ar_description">
            @error('ar_description')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Code barre') }}" />
            <input type="text"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_codebarre') border-red-500 bg-red-100 @enderror"
                wire:model.live="ar_codebarre" name="ar_codebarre">
            @error('ar_codebarre')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Unité de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Unité de vente') }}" />
            <div class="mt-1 p-2 bg-gray-100 rounded-md text-gray-600 text-sm border">
                {{ __('Unité') }}
            </div>
        </div>

        <!-- Quantité (Lecture seule car gérée par les entrées/sorties) -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Quantité actuelle') }}" />
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0"
                class="block mt-1 rounded-md border-gray-300 w-full bg-gray-100"
                wire:model="ar_qte" name="ar_qte" readonly>
            <p class="text-xs text-gray-500 mt-1">{{ __('Pour modifier la quantité, veuillez utiliser le module d\'entrées ou de sorties de stock.') }}</p>
            @error('ar_qte')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Quantité minimale -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Quantité minimale') }}" />
            {{-- CORRECTION : type="number" --}}
            <input type="number" min="0"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_qte_mini') border-red-500 bg-red-100 @enderror"
                wire:model="ar_qte_mini" name="ar_qte_mini">
            @error('ar_qte_mini')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Prix achat -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Prix achat') }}" />
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_achat') border-red-500 bg-red-100 @enderror"
                wire:model="ar_prix_achat" name="ar_prix_achat">
            @error('ar_prix_achat')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Prix de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Prix vente') }}" />
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0"
                class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_vente') border-red-500 bg-red-100 @enderror"
                wire:model="ar_prix_vente" name="ar_prix_vente">
            @error('ar_prix_vente')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="p-5 flex justify-between items-center bg-gray-100">
            <a href="{{ route('articles.index') }}" class="bg-red-600 rounded-md p-2 text-sm text-white">
                {{ __('Annuler') }}
            </a>
            <button class="bg-green-600 p-3 rounded-sm text-white text-sm" type="submit">{{__('Modifier')}}</button>
        </div>
    </form>
</div>