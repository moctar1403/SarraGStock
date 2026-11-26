<?php

namespace App\Livewire;

use App\Livewire\Traits\WithDelete;
use App\Models\Article;
use App\Models\Entrstock;
use App\Models\Fournisseur;
use App\Models\Vente;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ListeEntrees extends Component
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
        // Initialisation des dates au jour courant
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
        $entree=Entrstock::where('id','=',$this->deleteId)->first();
        //annuler une entree
        $article=Article::where('id',$entree->article_id)->first();
        $art_id=$article->id;
        $ent_qte=$entree->ent_qte;
        $ent_prix_achat=$entree->ent_prix_achat;
        $ar_qte=$article->ar_qte;
        //verification si la quantité qu'on veut annuler est dispo en stock avant la suppression
        if($ar_qte>=$ent_qte){
            // annuler_entree($art_id,$ent_qte,$ent_prix_achat);
            // $article->ar_qte-=$ent_qte;
            // $article->save();
            //actualisation situation fournisseur
            $fournisseur=Fournisseur::where('id',$entree->ent_fournisseur)->first();
            if ($fournisseur) {
                $total=$entree->ent_qte*$entree->ent_prix_achat;
                $fournisseur->four_situation-=$total;
                $fournisseur->save();
            }
            $entree->delete();
            annuler_entree($art_id,$ent_qte,$ent_prix_achat);
             //tracing
             $data="Annulation de l'entrée en stock id ".$entree->id." ";
             $model="App\Models\Entrstock";
             trace($data,$model);
            return redirect()->route('entrees.index')->with('success', __('entrée supprimée'));
        }
        else{
            return redirect()->route('entrees.index')->with('danger', "entrée n'est pas annulée car le stock réel est inférieur");
        }
        
    }
    public function render()
    {
        $query = Entrstock::with(['article', 'fournisseur'])
            ->whereHas('article', function($q) {
                $q->where('gerer_stock', 1);
            });

        // Filtre par date
        if ($this->date_debut && $this->date_fin) {
            $query->whereDate('ent_date', '>=', $this->date_debut)
                  ->whereDate('ent_date', '<=', $this->date_fin);
        }

        // Filtre par recherche (texte)
        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->whereHas('article', function($sub) {
                    $sub->where('ar_lib', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('fournisseur', function($sub) {
                    $sub->where('four_nom', 'like', '%' . $this->search . '%');
                })
                ->orWhere('ent_qte', 'like', '%' . $this->search . '%')
                ->orWhere('ent_prix_achat', 'like', '%' . $this->search . '%')
                ->orWhere('ent_prix_vente', 'like', '%' . $this->search . '%');
            });
        }

        $entrees = $query->orderByDesc('updated_at')->paginate(10);

        return view('livewire.liste-entrees', compact('entrees'));
    }
}
