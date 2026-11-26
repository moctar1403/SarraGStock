<div class="p-2 bg-white shadow-sm">
    <form method="POST" wire:submit.prevent="store">
        @csrf
        @method('post')

        <!-- Libellé Article -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Libellé Article') }}" />
            <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_lib') border-red-500 bg-red-100 @enderror" wire:model="ar_lib" name="ar_lib">
            @error('ar_lib') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Référence -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Référence') }}" />
            <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_reference') border-red-500 bg-red-100 @enderror" wire:model="ar_reference" name="ar_reference">
            @error('ar_reference') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Description -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Description') }}" />
            <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_description') border-red-500 bg-red-100 @enderror" wire:model="ar_description" name="ar_description">
            @error('ar_description') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Code barre -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Code barre') }}" />
            <input type="text" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_codebarre') border-red-500 bg-red-100 @enderror" wire:model="ar_codebarre" name="ar_codebarre">
            @error('ar_codebarre') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Unité de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Unité de vente') }}" />
            <select wire:model.live="ar_unite" class="block mt-1 rounded-md border-gray-300 w-full @error('ar_unite') border-red-500 bg-red-100 @enderror">
                <option value="">{{ __('Sélectionner une unité') }}</option>
                @foreach ($unitesListe as $item)
                    <option value="{{ $item->id }}">{{ __($item->unit_lib) }}</option>
                @endforeach
            </select>
            @error('ar_unite') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Quantité -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Quantité') }}" />
            @if($ar_unite2)
            <p class="text-green-500 text-sm mt-1">{{ __('Par') }} {{ __($ar_unite2->unit_lib) }}</p>
            @endif
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0" 
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_qte') border-red-500 bg-red-100 @enderror" 
                   wire:model.live.debounce.300ms="ar_qte" name="ar_qte">
            <p class="text-xs text-gray-500 mt-1">{{ __('Mettez 0 si vous ne voulez pas gérer le stock initialement.') }}</p>
            @error('ar_qte') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Quantité minimale -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Quantité minimale') }}" />
            @if($ar_unite2)
            <p class="text-green-500 text-sm mt-1">{{ __('Par') }} {{ __($ar_unite2->unit_lib) }}</p>
            @endif
            {{-- CORRECTION : type="number" --}}
            <input type="number" min="0" 
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_qte_mini') border-red-500 bg-red-100 @enderror" 
                   wire:model="ar_qte_mini" name="ar_qte_mini">
            @error('ar_qte_mini') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        {{-- SECTION PRIX D'ACHAT --}}
        <div class="p-5 bg-gray-50 border-t border-b">
            <h4 class="font-bold text-gray-700 mb-2">{{ __("Prix d'achat") }}</h4>
            
            {{-- Bascule (uniquement si Qté > 0) --}}
            @if($ar_qte > 0)
                <div class="flex space-x-4 mb-4">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="saisie_prix" value="total" class="form-radio text-blue-600">
                        <span class="ml-2 text-sm">{{ __('Saisir le prix total') }}</span>
                    </label>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="saisie_prix" value="unitaire" class="form-radio text-blue-600">
                        <span class="ml-2 text-sm">{{ __('Saisir le prix unitaire') }}</span>
                    </label>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Prix total achat -->
                <div class="flex flex-col">
                    <x-label value="{{ __('Prix total achat') }}" />
                    {{-- CORRECTION : type="number" --}}
                    <input type="number" step="any" min="0"
                           class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_achat_total') border-red-500 bg-red-100 @enderror 
                                  {{ ($ar_qte == 0 || $saisie_prix == 'unitaire') ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                           wire:model.live="ar_prix_achat_total" 
                           name="ar_prix_achat_total"
                           {{ ($ar_qte == 0 || $saisie_prix == 'unitaire') ? 'readonly' : '' }}>
                    @error('ar_prix_achat_total') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Prix achat unitaire -->
                <div class="flex flex-col">
                    <x-label value="{{ __('Prix achat unitaire') }}" />
                    {{-- CORRECTION : type="number" --}}
                    <input type="number" step="any" min="0"
                           class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_achat') border-red-500 bg-red-100 @enderror 
                                  {{ ($ar_qte > 0 && $saisie_prix == 'total') ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                           wire:model.live="ar_prix_achat" 
                           name="ar_prix_achat" 
                           {{ ($ar_qte > 0 && $saisie_prix == 'total') ? 'readonly' : '' }}>
                    @error('ar_prix_achat') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <!-- Prix de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Prix de vente') }}" />
            @if($ar_unite2)
            <p class="text-green-500 text-sm mt-1">{{ __('Par') }} {{ __($ar_unite2->unit_lib) }}</p>
            @endif
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0"
                   class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_vente') border-red-500 bg-red-100 @enderror" 
                   wire:model="ar_prix_vente" name="ar_prix_vente">
            @error('ar_prix_vente') <div class="text-red-500 mt-1 text-sm">{{ $message }}</div> @enderror
        </div>

        <!-- Boutons d'action -->
        <div class="p-5 flex justify-between items-center bg-gray-100 rounded-b-lg">
            <a href="{{ route('articles.index') }}" class="bg-red-600 hover:bg-red-700 rounded-md px-4 py-2 text-sm text-white transition">
                {{ __('Annuler') }}
            </a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md text-sm text-white transition">
                {{ __('Ajouter') }}
            </button>
        </div>
    </form>
</div>