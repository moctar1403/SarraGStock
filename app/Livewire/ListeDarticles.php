<?php

namespace App\Livewire;

use App\Models\Unite;
use App\Models\Article;
use Livewire\Component;
use App\Models\Darticle;
use App\Models\Entrstock;
use App\Models\Sortstock;
use Livewire\WithPagination;
use App\Livewire\Traits\WithDelete;

class ListeDarticles extends Component
{
    use WithPagination;
    public $search = '';
    
    use WithDelete {
        delete as protected traitDelete;
    }

    public function delete()
    {
        $darticle = Darticle::find($this->deleteId);
        
        if (!$darticle) {
            return redirect()->route('darticles.index')->with('danger', __('Configuration introuvable.'));
        }

        // 1. Récupérer l'article de détail AVANT de supprimer la liaison
        $articleDetail = Article::find($darticle->dar_detail);

        if ($articleDetail) {
            // 2. Remettre l'unité à "Unité" (ID 1)
            // On peut chercher par nom pour être plus sûr, mais l'ID 1 est généralement "Unité"
            $uniteNormale = Unite::where('unit_lib', 'like', '%unité%')
                                  ->where('unit_lib', 'not like', '%détail%')
                                  ->first();
            
            $articleDetail->ar_unite = $uniteNormale ? $uniteNormale->id : 1;
            $articleDetail->save();
        }

        // 3. Supprimer la liaison
        $darticle->delete();
        
        // Tracing
        $data = "Suppression de la liaison d'article de détail id " . $darticle->id;
        $model = "App\Models\Darticle";
        trace($data, $model);
        
        return redirect()->route('darticles.index')->with('success', __('La liaison est supprimée et l\'article a retrouvé son unité d\'origine.'));        
    }

        public function render()
    { 
        $query = Darticle::query();

        if (!empty($this->search)) {
            $query->whereHas('articlePrincipal', function($q) {
                $q->where('ar_lib', 'like', '%' . $this->search . '%')
                  ->orWhere('ar_reference', 'like', '%' . $this->search . '%')
                  ->orWhere('ar_codebarre', 'like', '%' . $this->search . '%');
            })->orWhereHas('articleDetail', function($q) {
                $q->where('ar_lib', 'like', '%' . $this->search . '%')
                  ->orWhere('ar_reference', 'like', '%' . $this->search . '%')
                  ->orWhere('ar_codebarre', 'like', '%' . $this->search . '%');
            });
        }

        $darticles = $query->orderBy('id')->paginate(10);

        return view('livewire.liste-darticles', compact('darticles'));
    }
}