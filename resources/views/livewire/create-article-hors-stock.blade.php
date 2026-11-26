<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-center mb-6">{{ __('Créer un Article Hors Stock') }}</h2>

    {{-- Affichage des erreurs ou succès --}}
    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session()->has('danger'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('danger') }}</div>
    @endif

    <form wire:submit.prevent="store">
        @csrf

        <!-- Libellé Article -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Libellé Article') }}" />
            <input type="text"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_lib') border-red-500 bg-red-100 @enderror"
                   wire:model="ar_lib">
            @error('ar_lib')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Référence -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Référence') }}" />
            <input type="text"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_reference') border-red-500 bg-red-100 @enderror"
                   wire:model="ar_reference">
            @error('ar_reference')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Description') }}" />
            <input type="text"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_description') border-red-500 bg-red-100 @enderror"
                   wire:model="ar_description">
            @error('ar_description')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Code barre -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Code barre') }}" />
            <input type="text"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_codebarre') border-red-500 bg-red-100 @enderror"
                   wire:model="ar_codebarre">
            @error('ar_codebarre')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Catégorie -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Catégorie') }}" />
            <select wire:model.live="categorie_id"
                    class="block mt-1 rounded-md border-gray-300 w-full @error('categorie_id') border-red-500 bg-red-100 @enderror">
                <option value="">{{ __('Sélectionner une catégorie') }}</option>
                @foreach ($categoriesList as $cat)
                    <option value="{{ $cat->id }}">{{ __($cat->nom) }}</option>
                @endforeach
            </select>
            @error('categorie_id')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Unité de vente (Informative) -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Unité de vente') }}" />
            <div class="mt-1 p-2 bg-gray-100 rounded-md text-gray-600 text-sm border">
                {{ __('Vendu à l\'unité') }}
            </div>
        </div>

        <!-- Prix de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Prix de vente') }}" />
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_vente') border-red-500 bg-red-100 @enderror"
                   wire:model="ar_prix_vente">
            @error('ar_prix_vente')
                <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
            @enderror
        </div>

        <!-- Boutons d'action -->
        <div class="p-5 flex justify-between items-center bg-gray-100 rounded-b-lg">
            <a href="{{ route('articles.hors_stock.index') }}" 
               class="bg-red-600 hover:bg-red-700 rounded-md px-4 py-2 text-sm text-white transition">
                {{ __('Annuler') }}
            </a>
            <button type="submit" 
                    class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md text-sm text-white transition">
                {{ __('Ajouter') }}
            </button>
        </div>
    </form>
</div>