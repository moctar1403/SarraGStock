<div class="mt-5">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
        
        {{-- En-tête avec recherche, dates et bouton d'action --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
            
            {{-- Barre de recherche et Dates --}}
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <div class="w-full md:w-64">
                    <input type="text" 
                           class="block rounded-md border-gray-300 w-full" 
                           placeholder="{{ __('Rechercher (Article...)') }}"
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

            {{-- Bouton d'action --}}
            <div class="flex flex-wrap gap-2 w-full md:w-auto justify-end">
                @can('create article')
                    @include('partials.bouton_ajouter', [
                        'url' => route('sorties.detail'),
                        'texte' => __('Effectuer une opération de détail'),
                        'couleur' => 'blue',
                        'icone' => true,
                    ])
                @endcan
            </div>
        </div>

        {{-- Tableau des données --}}
        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="py-4 inline-block min-w-full">
                    <div class="overflow-hidden">
                        <table class="min-w-full text-center">
                            <thead class="border-b bg-gray-50">
                                <tr>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Date') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Id') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Article principal') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Article de détail') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Qté principale') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Qté détaillée/unité') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Qté totale détaillée') }}</th>
                                    <th class="text-sm font-medium text-gray-900 px-2 py-2">{{ __('Actions') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($listedetails as $item)
                                    <tr class="border-b-2 border-gray-100 hover:bg-gray-50">
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->created_at->format('d/m/Y') }}</td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->id }}</td>
                                        {{-- CORRECTION : On utilise les relations --}}
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->articlePrincipal->ar_lib ?? __('Non défini') }}</td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">{{ $item->articleDetail->ar_lib ?? __('Non défini') }}</td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->lds_qte_pr) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->lds_qte_pr_par_ds) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-gray-900 px-2 py-2">
                                            <span class="number-cell">{!! format_number($item->lds_qte_ds) !!}</span>
                                        </td>
                                        <td class="text-sm font-medium text-center whitespace-nowrap">
                                            <div class="flex justify-center space-x-1 rtl:space-x-reverse">
                                                @can('delete listedetails')
                                                    @include('partials.boutton_supprimer')
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="{{ image_empty() }}" alt="" class="w-20 h-20 mb-2">
                                                <p class="text-gray-500">{{ __('Aucun élément trouvé!') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $listedetails->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de confirmation --}}
    @include('partials.confirm-delete-modal')
</div>