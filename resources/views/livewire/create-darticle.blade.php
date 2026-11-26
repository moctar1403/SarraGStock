<div class="p-2 bg-white shadow-sm">
    <form method="POST" wire:submit.prevent="store">
        @csrf
        @method('post')

        {{-- SECTION 1 : ARTICLE PRINCIPAL --}}
        <div class="bg-gray-50 p-5 border-b mb-4">
            <h3 class="text-lg font-bold text-gray-700 mb-4">{{ __('Article Principal') }}</h3>
            <div class="flex flex-col">
                <x-label value="{!! __('Choisissez l\'article principal') !!}" />
                <select class="block mt-1 rounded-md border-gray-300 w-64 @error('dar_principal') border-red-500 bg-red-100 @enderror"
                        wire:model.live="dar_principal" name="dar_principal">
                    <option value="0">{{ __('------') }}</option>
                    @foreach ($articlesList as $item)
                        <option value="{{ $item->id }}">{{ $item->ar_lib }}</option>
                    @endforeach
                </select>
                @error('dar_principal') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- SECTION 2 : CHOIX DU MODE POUR L'ARTICLE DE DÉTAIL --}}
        <div class="p-5 border-b mb-4">
            <h3 class="text-lg font-bold text-gray-700 mb-4">{{ __('Article de Détail') }}</h3>
            
            <div class="flex space-x-6 mb-4">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="radio" wire:model.live="mode_creation" value="nouveau" class="form-radio text-blue-600">
                    <span class="ml-2">{{ __('Créer un nouvel article') }}</span>
                </label>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="radio" wire:model.live="mode_creation" value="existant" class="form-radio text-blue-600">
                    <span class="ml-2">{{ __('Sélectionner un article existant') }}</span>
                </label>
            </div>

            {{-- MODE NOUVEAU : Formulaire de création --}}
            @if($mode_creation === 'nouveau')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col">
                        <x-label value="{{ __('Libellé Article') }}" />
                        <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_lib') border-red-500 bg-red-100 @enderror" wire:model="ar_lib" name="ar_lib">
                        @error('ar_lib') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex flex-col">
                        <x-label value="{{ __('Référence') }}" />
                        <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_reference') border-red-500 bg-red-100 @enderror" wire:model="ar_reference" name="ar_reference">
                        @error('ar_reference') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex flex-col">
                        <x-label value="{{ __('Description') }}" />
                        <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_description') border-red-500 bg-red-100 @enderror" wire:model="ar_description" name="ar_description">
                        @error('ar_description') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex flex-col">
                        <x-label value="{{ __('Code barre') }}" />
                        <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_codebarre') border-red-500 bg-red-100 @enderror" wire:model="ar_codebarre" name="ar_codebarre">
                        @error('ar_codebarre') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex flex-col">
                        <x-label value="{{ __('Prix de vente') }}" />
                        {{-- CORRECTION : type="number" --}}
                        <input type="number" step="any" min="0" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_vente') border-red-500 bg-red-100 @enderror" wire:model="ar_prix_vente" name="ar_prix_vente">
                        @error('ar_prix_vente') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex flex-col">
                        <x-label value="{{ __('Quantité minimale') }}" />
                        {{-- CORRECTION : type="number" --}}
                        <input type="number" min="0" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_qte_mini') border-red-500 bg-red-100 @enderror" wire:model="ar_qte_mini" name="ar_qte_mini">
                        @error('ar_qte_mini') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                    </div>
                </div>
            @endif

            {{-- MODE EXISTANT : Liste déroulante --}}
            @if($mode_creation === 'existant')
                <div class="flex flex-col">
                    <x-label value="{{ __('Choisissez l\'article existant') }}" />
                    <select class="block mt-1 rounded-md border-gray-300 w-64 @error('dar_detail_existant') border-red-500 bg-red-100 @enderror"
                            wire:model.live="dar_detail_existant" name="dar_detail_existant">
                        <option value="0">{{ __('------') }}</option>
                        @foreach ($articlesDetailExistants as $item)
                            <option value="{{ $item->id }}">{{ $item->ar_lib }}</option>
                        @endforeach
                    </select>
                    @error('dar_detail_existant') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
                </div>
            @endif
        </div>

        {{-- SECTION 3 : LIAISON (QUANTITÉ) --}}
        <div class="p-5 bg-blue-50 border-b mb-4">
            <h3 class="text-lg font-bold text-blue-800 mb-4">{{ __('Liaison (Détail)') }}</h3>
            <div class="flex flex-col">
                <x-label value="{!! __('Quantité de l\'article détail par unité d\'article principal') !!}" />
                {{-- CORRECTION : type="number" --}}
                <input type="number" step="any" min="0" class="block mt-1 rounded-md border-gray-300 w-64 @error('dar_qte') border-red-500 bg-red-100 @enderror" wire:model="dar_qte" name="dar_qte" placeholder="Ex: 12">
                @error('dar_qte') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="p-5 flex justify-between items-center bg-gray-100 rounded-b-lg">
            <a href="{{route('darticles.index')}}" class="bg-red-600 hover:bg-red-700 rounded-md px-4 py-2 text-sm text-white transition">
                {{ __('Annuler') }}
            </a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md text-sm text-white transition">
                {{ __('Créer et Lier l\'Article de Détail') }}
            </button>
        </div>
    </form>
</div>