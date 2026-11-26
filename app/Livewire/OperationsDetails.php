<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use App\Models\Entrstock;
use App\Models\Sortstock;
use App\Models\Listedetail;
use Livewire\WithPagination;
use App\Livewire\Traits\WithDelete;
use Illuminate\Support\Carbon;

class OperationsDetails extends Component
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
        $listedetail = Listedetail::find($this->deleteId);
        
        if (!$listedetail) {
            return redirect()->route('darticles.listedetails.operation')->with('danger', 'Opération introuvable.');
        }

        $ar_principal = Article::find($listedetail->lds_principal);
        $ar_secondaire = Article::find($listedetail->lds_detail);
        $entree = Entrstock::where('iddetail', $listedetail->id)->first();
        $sortie = Sortstock::where('iddetail', $listedetail->id)->first();
        
        if ($ar_principal && $ar_secondaire) {
            // Vérification si la quantité de détail existe 
            if ($ar_secondaire->ar_qte < $listedetail->lds_qte_ds) {
                return redirect()->route('darticles.listedetails.operation')->with('danger', __('Cette opération ne peut pas être exécutée car la quantité de détail est supérieure à la quantité réelle.'));
            } else {
                // Suppression de la qte de détail sur l'article secondaire
                $ar_secondaire->ar_qte -= $listedetail->lds_qte_ds;
                $ar_secondaire->save();
                // Ajout de la qte de détail sur l'article primaire
                $ar_principal->ar_qte += $listedetail->lds_qte_pr;
                $ar_principal->save();
                
                // Suppression l'enregistrement dans la table entree
                if ($entree) {
                    $entree->delete();
                }
                // Suppression l'enregistrement dans la table sortie
                if ($sortie) {
                    $sortie->delete();
                }
                // Suppression de la liste de detail
                if ($listedetail) {
                    $listedetail->delete();
                }
                // Tracing
                $data = "Suppression de l'article id " . $listedetail->id . " ";
                $model = "App\Models\Listedetail";
                trace($data, $model);
                
                return redirect()->route('darticles.listedetails.operation')->with('success', __("L'opération de détail article est supprimée"));
            }
        } else {
            return redirect()->route('darticles.listedetails.operation')->with('danger', 'Il y a une erreur');
        }
    }
    
    public function render()
    { 
        $query = Listedetail::query();

        // Filtre par date
        if ($this->date_debut && $this->date_fin) {
            $query->whereDate('created_at', '>=', $this->date_debut)
                  ->whereDate('created_at', '<=', $this->date_fin);
        }

        // Filtre par recherche
        if (!empty($this->search)) {
            $query->where(function($q) {
                // Recherche sur l'article principal
                $q->whereHas('articlePrincipal', function($sub) {
                    $sub->where('ar_lib', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_reference', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_codebarre', 'like', '%' . $this->search . '%');
                })
                // OU recherche sur l'article de détail
                ->orWhereHas('articleDetail', function($sub) {
                    $sub->where('ar_lib', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_reference', 'like', '%' . $this->search . '%')
                        ->orWhere('ar_codebarre', 'like', '%' . $this->search . '%');
                });
            });
        }

        $listedetails = $query->orderByDesc('created_at')->paginate(10); 

        return view('livewire.operations-details', compact('listedetails'));
    }
}