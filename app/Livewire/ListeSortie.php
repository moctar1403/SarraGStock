<?php

namespace App\Livewire;

use App\Models\Sortstock;
use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;
use App\Livewire\Traits\WithDelete;
use Illuminate\Support\Carbon;

class ListeSortie extends Component
{
    use WithPagination;
    
    use WithDelete {
        delete as protected traitDelete;
    }

    public $search = '';
    public $date_debut;
    public $date_fin;

    public function mount()
    {
        $this->date_debut = Carbon::today()->format('Y-m-d');
        $this->date_fin = Carbon::today()->format('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingDateDebut()
    {
        $this->resetPage();
    }

    public function updatingDateFin()
    {
        $this->resetPage();
    }

    public function delete()
    {
        $sortie = Sortstock::find($this->deleteId);
        
        if (!$sortie) {
            return redirect()->route('sorties.index')->with('danger', __('Sortie introuvable.'));
        }

        // Annuler une sortie
        $article = Article::find($sortie->article_id);
        if ($article) {
            $article->ar_qte += $sortie->sor_qte;
            $article->save();
        }
        
        $sortie->delete();
        
        // Tracing
        $data = "Suppression de la sortie id " . $sortie->id . " ";
        $model = "App\Models\Sortstock";
        trace($data, $model);
        
        return redirect()->route('sorties.index')->with('success', __('Sortie supprimée'));
    }

    public function render()
    {
        // On charge la relation article pour éviter le N+1
        $query = Sortstock::with('article')
            ->whereHas('article', function($q) {
                $q->where('gerer_stock', 1);
            });

        // Filtre par date
        if ($this->date_debut && $this->date_fin) {
            $query->whereDate('sor_date', '>=', $this->date_debut)
                  ->whereDate('sor_date', '<=', $this->date_fin);
        }

        // Filtre par recherche
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->whereHas('article', function($sub) {
                    $sub->where('ar_lib', 'like', '%' . $this->search . '%');
                })
                ->orWhere('sor_qte', 'like', '%' . $this->search . '%')
                ->orWhere('sor_prix_achat', 'like', '%' . $this->search . '%')
                ->orWhere('sor_prix_vente', 'like', '%' . $this->search . '%')
                ->orWhere('sor_motif', 'like', '%' . $this->search . '%')
                ->orWhere('sor_observations', 'like', '%' . $this->search . '%');
            });
        }

        $sorties = $query->orderByDesc('updated_at')->paginate(10);

        return view('livewire.liste-sortie', compact('sorties'));
    }
}