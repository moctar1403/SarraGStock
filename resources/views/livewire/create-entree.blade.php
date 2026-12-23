<div class="p-2 bg-white shadow-sm">
    <form method="POST" wire:submit.prevent="store">
        @csrf
        @method('post')

        <!-- Sélection article -->
        <div class="p-5 flex flex-col">
            <label for="article_id">{{ __('Sélectionner un article') }}</label>
            
            @if ($this->current_article)
                <p class="text-green-500 mt-1">
                    {{ __('Article') }}: {{ $this->current_article->ar_lib }}
                </p>
            @endif
            
            <select id="article_id" class="block mt-1 rounded-md border-gray-300 w-64 @error('article_id') border-red-500 bg-red-100 @enderror" 
                wire:model.live='article_id' wire:click="resetSearchArticle">
                <option value='0'>------</option>
                @foreach ($articlesList as $item)
                    <option value="{{ $item->id }}">{{ $item->ar_lib }}</option>
                @endforeach
            </select>
            @error('article_id') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
            
            <div class="text-green-500 mt-2">{{ __('Recherche rapide de l\'article') }}</div>
            <input type="text" placeholder="{{ __('Id, Référence, CB') }}" class="w-64 block mt-1 rounded-md border-gray-300" wire:model.live="recherche_article">
        </div>

        <!-- Sélection fournisseur -->
        <div class="p-5 flex flex-col">
            <label for="fournisseur_id">{{ __('Sélectionner un fournisseur') }}</label>
            
            @if ($this->current_fournisseur)
                <p class="text-green-500 mt-1">
                    {{ __('Fournisseur') }}: {{ $this->current_fournisseur->four_nom }} {{ $this->current_fournisseur->four_societe }}
                </p>
            @endif
            
            <select id="fournisseur_id" class="block mt-1 rounded-md border-gray-300 w-64 @error('fournisseur_id') border-red-500 bg-red-100 @enderror" wire:model.live='fournisseur_id' wire:click="resetSearchFournisseur">
                <option value="0">------</option>
                @foreach ($fournisseursList as $item)
                    <option value="{{ $item->id }}">{{ $item->four_nom }}</option>
                @endforeach
            </select>
            @error('fournisseur_id') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
            
            <div class="text-green-500 mt-2">{{ __('Recherche rapide du fournisseur') }}</div>
            <input type="text" class="w-64 block mt-1 rounded-md border-gray-300" wire:model.live="recherche_fournisseur" placeholder="{{ __('Id, Tél, Email') }}">
        </div>

        <!-- Quantité -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Quantité') }}" />
            @if ($this->current_article)
                <p class="text-sm text-gray-600 mt-1">
                    {{ __('Quantité actuelle') }}: <span class="text-green-500 font-semibold">{{ $this->qute_actuelle }} {{ $this->unite }}</span>
                </p>
            @endif
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0" class="block mt-1 rounded-md border-gray-300 w-64 @error('ent_qte') border-red-500 bg-red-100 @enderror" wire:model.live="ent_qte" name="ent_qte">
            @error('ent_qte') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- SECTION PRIX D'ACHAT --}}
        <div class="p-5 bg-gray-50 border-t border-b">
            <h4 class="font-bold text-gray-700 mb-2">{{ __("Prix d'achat") }}</h4>
            
            {{-- Bascule --}}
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Prix total achat -->
                <div class="flex flex-col">
                    <x-label value="{{ __('Prix total achat') }}" />
                    {{-- CORRECTION : type="number" --}}
                    <input type="number" step="any" min="0"
                           class="block mt-1 rounded-md border-gray-300 w-full @error('ar_prix_achat_total') border-red-500 bg-red-100 @enderror 
                                  {{ $saisie_prix == 'unitaire' ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                           wire:model.live="ar_prix_achat_total" 
                           name="ar_prix_achat_total"
                           {{ $saisie_prix == 'unitaire' ? 'readonly' : '' }}>
                    @error('ar_prix_achat_total') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
                </div>

                <!-- Prix achat unitaire -->
                <div class="flex flex-col">
                    <x-label value="{{ __('Prix achat unitaire') }}" />
                    @if ($this->current_article)
                        <p class="text-sm text-gray-600 mt-1">
                            {{ __('Prix achat actuel') }}: <span class="text-green-500 font-semibold">{!! format_number($this->prix_achat_actuel) !!}</span>
                        </p>
                    @endif
                    {{-- CORRECTION : type="number" --}}
                    <input type="number" step="any" min="0"
                           class="block mt-1 rounded-md border-gray-300 w-full @error('ent_prix_achat') border-red-500 bg-red-100 @enderror 
                                  {{ $saisie_prix == 'total' ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                           wire:model.live="ent_prix_achat" 
                           name="ent_prix_achat" 
                           {{ $saisie_prix == 'total' ? 'readonly' : '' }}>
                    @error('ent_prix_achat') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <!-- Prix de vente -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Prix de vente') }}" />
            @if ($this->current_article)
                <p class="text-sm text-gray-600 mt-1">
                    {{ __('Prix de vente actuel') }}: <span class="text-green-500 font-semibold">{!! format_number($this->prix_vente_actuel) !!}</span>
                </p>
            @endif
            {{-- CORRECTION : type="number" --}}
            <input type="number" step="any" min="0" class="block mt-1 rounded-md border-gray-300 w-64 @error('ent_prix_vente') border-red-500 bg-red-100 @enderror" wire:model="ent_prix_vente" name="ent_prix_vente">
            @error('ent_prix_vente') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
        </div>

        <!-- Date -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Date') }}" />
            <input type="date" class="block mt-1 rounded-md border-gray-300 w-64 @error('ent_date') border-red-500 bg-red-100 @enderror" wire:model="ent_date" name="ent_date">
            @error('ent_date') <div class="text-red-500 mt-1">{{ $message }}</div> @enderror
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