<div class="mt-5">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
        
        {{-- En-tête avec recherche, dates et boutons d'ajout --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
            
            {{-- Barre de recherche et Dates --}}
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <div class="w-full md:w-64">
                    <input type="text" 
                           class="block rounded-md border-gray-300 w-full" 
                           placeholder="{{ __('Rechercher (Article, Motif...)') }}"
                           wire:model.live.debounce.300ms="search">
                </div>
                
                <div class="flex items-center gap-2">
                    <input type="date" 
                           class="rounded-md border-gray-300 text-sm" 
                           wire:model.live="date_debut"
                           title="{{ __('Date de début') }}">
                    <span class="text-gray-500">-</span>
                    <input type="date" 
                           class="rounded-md border-gray-300 text-sm" 
                           wire:model.live="date_fin"
                           title="{{ __('Date de fin') }}">
                </div>
            </div>

            {{-- Boutons d'ajout --}}
            <div class="flex space-x-2 rtl:space-x-reverse w-full md:w-auto justify-end">
                @can('create sortie')
                    @include('partials.bouton_ajouter', [
                        'url' => route('sorties.create'),
                        'texte' => __('Nouvelle sortie de stock'),
                        'couleur' => 'blue',
                        'icone' => true,
                    ])
                @endcan
            </div>
        </div>

        {{-- Tableau des sorties --}}
        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="py-4 inline-block min-w-full">
                    <div class="overflow-hidden">
                        <table class="min-w-full text-center">
                            <thead class="border-b bg-gray-50">
                                <tr style="vertical-align:middle">
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Date') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Article') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Quantité') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Prix achat') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Prix vente') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Motif') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Observations') }}</th>
                                    <th class="text-sm font-medium text-gray-900">{{ __('Actions') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($sorties as $item)
                                    <tr class="border-b-2 border-gray-100 hover:bg-gray-50" style="vertical-align:middle">
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->updated_at->format('d/m/Y') }}</td>
                                        
                                        {{-- CORRECTION : On utilise la relation article --}}
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->article->ar_lib ?? '' }}</td>
                                        
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->sor_qte) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->sor_prix_achat) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->sor_prix_vente) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            @php
                                                $motifColor = match($item->sor_motif) {
                                                    'vente' => 'bg-green-100 text-green-800',
                                                    'perte' => 'bg-red-100 text-red-800',
                                                    'detail' => 'bg-blue-100 text-blue-800',
                                                    default => 'bg-gray-100 text-gray-800'
                                                };
                                            @endphp
                                            <span class="px-2 py-1 {{ $motifColor }} rounded-full text-xs">
                                                {{ __(ucfirst($item->sor_motif)) }}
                                            </span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ __($item->sor_observations) }}</td>
                                        
                                        <td class="text-sm font-medium text-center whitespace-nowrap">
                                            <div class="flex justify-center space-x-1 rtl:space-x-reverse">
                                                @if($item->sor_motif == 'perte')
                                                    @can('delete sortie')
                                                        @include('partials.boutton_supprimer')
                                                    @endcan
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="{{ image_empty() }}" alt="" class="w-20 h-20 mb-2">
                                                <div class="text-gray-500">{{ __('Aucun élément trouvé!') }}</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="mt-3">
                            {{ $sorties->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @include('partials.confirm-delete-modal')
</div>