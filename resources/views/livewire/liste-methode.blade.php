<div class="mt-5">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
        {{-- En-tête avec recherche et bouton d'ajout --}}
        <div class="flex justify-between items-center mb-4">
            {{-- Barre de recherche --}}
            <div class="w-1/3">
                <input type="text" 
                       class="block mt-1 rounded-md border-gray-300 w-full" 
                       placeholder="{{ __('Rechercher') }}"
                       wire:model.live="search">
            </div>
            
            {{-- Bouton d'ajout --}}
            @include('partials.bouton_ajouter', [
                'url' => route('methodes.create'),
                'texte' => __('Ajouter une méthode de paiement'),
                'couleur' => 'blue',
                'icone' => true,
            ])
        </div>

        {{-- Tableau des méthodes de paiement --}}
        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="py-4 inline-block min-w-full">
                    <div class="overflow-hidden">
                        <table class="min-w-full text-center">
                            {{-- En-tête du tableau --}}
                            <thead class="border-b bg-gray-50">
                                <tr style="vertical-align:middle">
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Id') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Nom') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Téléphone') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Active') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Solde réel') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Solde des ventes') }}</th>
                                    <th class="text-sm font-medium text-gray-900">{{ __('Actions') }}</th>
                                </tr>
                            </thead>

                            {{-- Corps du tableau --}}
                            <tbody>
                                @forelse ($methodes as $item)
                                    <tr class="border-b-2 border-gray-100 hover:bg-gray-50" style="vertical-align:middle">
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->id }}</td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ __($item->meth_nom) }}</td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->meth_tel) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            @if ($item->meth_active)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">{{ __('Oui') }}</span>
                                            @else
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">{{ __('Non') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->meth_solder) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->meth_soldev) !!}</span>
                                        </td>
                                        
                                        {{-- Actions --}}
                                        <td class="text-sm font-medium text-center whitespace-nowrap">
                                            <div class="flex justify-center space-x-1 rtl:space-x-reverse items-center">
                                                
                                                {{-- Bouton Réinitialiser --}}
                                                @can('update methode')
                                                    @if(($item->meth_solder != 0 || $item->meth_soldev != 0) && stripos($item->meth_nom, 'crédit') === false && stripos($item->meth_nom, 'credit') === false)
                                                        <button type="button"
                                                                x-data
                                                                @click="$dispatch('open-reset-modal', {
                                                                    message: '{{ __('Voulez-vous vraiment réinitialiser les soldes de :name ?', ['name' => $item->meth_nom]) }}',
                                                                    url: '{{ route('methodes.reset', $item->id) }}'
                                                                })"
                                                                class="bg-orange-500 hover:bg-orange-600 text-white px-2 py-1 rounded text-xs font-bold transition"
                                                                title="{{ __('Réinitialiser les soldes') }}">
                                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                            </svg>
                                                        </button>
                                                    @endif
                                                @endcan

                                                {{-- Bouton Modifier --}}
                                                @can('update methode')
                                                @if (($item->id)>2)
                                                    @include('partials.boutton_modifier', [
                                                        'url' => route('methodes.edit', $item->id)
                                                    ])
                                                @endif
                                                @endcan
                                                
                                                {{-- Bouton Supprimer --}}
                                                @can('delete methodes')
                                                    @if (($item->id)>5)
                                                        @include('partials.boutton_supprimer')
                                                    @endif
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="{{ image_empty() }}" alt="" class="w-20 h-20 mb-2">
                                                <div class="text-gray-500">{{ __('Aucun élément trouvé!') }}</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $methodes->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Modaux --}}
    @include('partials.confirm-delete-modal')
    @include('partials.confirm-reset-modal')
</div>