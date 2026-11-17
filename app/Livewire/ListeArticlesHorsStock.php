<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;
use App\Livewire\Traits\WithDelete;
use Illuminate\Support\Facades\Gate;

class ListeArticlesHorsStock extends Component
{
    use WithPagination;
    
    public $search = '';
    
    use WithDelete {
        delete as protected traitDelete;
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    // Suppression d'un seul article
    public function delete()
    {
        if (!Gate::allows('delete article')) {
            return redirect()->route('articles.hors_stock.index')
                ->with('danger', "Vous n'avez pas la permission de suppression");
        }
        
        $article = Article::find($this->deleteId);
        
        if (!$article) {
            return redirect()->route('articles.hors_stock.index')
                ->with('danger', __("Article non trouvé"));
        }

        // Sécurité : On s'assure qu'on ne supprime pas un article de stock par erreur
        if ($article->gerer_stock == 1) {
            return redirect()->route('articles.hors_stock.index')
                ->with('danger', __("Cet article est géré en stock, suppression impossible ici."));
        }
        
        $libelle = $article->ar_lib;
        $article->delete();
        
        $data = __('Suppression de l\'article hors stock id :id libelle :libelle', [
            'id' => $article->id,
            'libelle' => $libelle
        ]);
        trace($data, "App\Models\Article");
        
        $this->reset('deleteId');
        return redirect()->route('articles.hors_stock.index')
            ->with('success', __('Article') . ' ' . $libelle . ' ' . __('supprimé'));
    }
    
    public function render()
    {
        // On ne récupère QUE les articles hors stock
        $query = Article::with('categorie')
            ->where('gerer_stock', 0) 
            ->when($this->search, function ($q) {
                $q->where(function($sub) {
                    $sub->where('ar_lib', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_description', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_reference', 'like', '%' . $this->search . '%');
                });
            });

        $articles = $query->orderByDesc('id')->paginate(10);
        
        return view('livewire.liste-articles-hors-stock', [
            'articles' => $articles,
        ]);
    }
}