<div class="p-2 bg-white shadow-sm">
    <form method="POST" wire:submit.prevent="store">
        @csrf
        @method('post')

        <!-- Sélection fournisseur -->
        <div class="p-5 flex flex-col">
            <label for="fournisseur_id">{{ __('Sélectionner un fournisseur (Crédit)') }}</label>
            
            <select id="fournisseur_id"
                    class="block mt-1 rounded-md border-gray-300 w-64 @error('fournisseur_id') border-red-500 bg-red-100 @enderror"
                    wire:model.live='fournisseur_id'>
                <option value="">{{ __('------') }}</option>
                @foreach ($fournisseursList as $item)
                    <option value="{{ $item->id }}">{{ $item->four_nom }} (Crédit: {!! format_number(abs($item->four_situation)) !!})</option>
                @endforeach
            </select>
            @error('fournisseur_id')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror

            {{-- NOUVEAU : Recherche rapide --}}
            <div class="mt-2 text-green-500">
                {{ __('Recherche rapide du fournisseur') }}
            </div>
            <input type="text"
                   placeholder="{{ __('Id, Tél, Email') }}"
                   class="w-64 block mt-1 rounded-md border-gray-300"
                   wire:model.live="recherche_fournisseur">
        </div>

        <!-- Montant -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Montant à encaisser') }}" />
            
            @if ($this->current_fournisseur)
                <p class="text-sm text-gray-600 mt-1">
                    {{ __('Crédit disponible chez le fournisseur') }} : 
                    <span class="text-red-500 font-semibold">
                        {!! format_number(abs($this->current_fournisseur->four_situation)) !!}
                    </span>
                </p>
            @endif
            
            <input type="number" step="any" min="0"
                   class="block mt-1 rounded-md border-gray-300 w-64 @error('enc_montant') border-red-500 bg-red-100 @enderror"
                   wire:model.live="enc_montant" 
                   name="enc_montant">
            @error('enc_montant')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Type de paiement -->
        <div class="p-5 flex flex-col">
            <label for="enc_type_p">{{ __('Moyen de l\'encaissement') }}</label>
            <select id="enc_type_p"
                    class="block mt-1 rounded-md border-gray-300 w-64 @error('enc_type_p') border-red-500 bg-red-100 @enderror"
                    wire:model.live='enc_type_p' wire:click="resetSearchFournisseur">
                <option value="">{{ __('------') }}</option>
                @foreach ($methodesList as $item)
                    <option value="{{ $item->id }}">{{ __($item->meth_nom) }}</option>
                @endforeach
            </select>
            @error('enc_type_p')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Date -->
        <div class="p-5 flex flex-col">
            <x-label value="{{ __('Date') }}" />
            <input type="date"
                   class="block mt-1 rounded-md border-gray-300 w-64 @error('enc_date') border-red-500 bg-red-100 @enderror"
                   wire:model="enc_date" 
                   name="enc_date">
            @error('enc_date')
                <div class="text-red-500 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Boutons d'action -->
        <div class="p-5 flex justify-between items-center bg-gray-100 rounded-b-lg">
            <a href="{{ route('tiers.fournisseurs.encaisse_index') }}" 
               class="bg-red-600 hover:bg-red-700 rounded-md px-4 py-2 text-sm text-white transition">
                {{ __('Annuler') }}
            </a>
            <button type="submit" 
                    class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md text-sm text-white transition">
                {{ __('Encaisser') }}
            </button>
        </div>
    </form>
</div>