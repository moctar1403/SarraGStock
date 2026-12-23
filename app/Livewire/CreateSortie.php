<?php

namespace App\Livewire;

use App\Livewire\Traits\WithQuickSearchArticle; // <-- IMPORT AJOUTÉ
use App\Models\Unite;
use App\Models\Article;
use Livewire\Component;
use App\Models\Sortstock;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\Auth;
use Exception;

class CreateSortie extends Component
{
    use WithQuickSearchArticle; // <-- TRAIT AJOUTÉ

    // public $article_id='0'; // <-- Géré par le trait
    // public $recherche_article; // <-- Géré par le trait
    // public $current_article=null; // <-- Géré par le trait

    public $sor_qte;
    public $sor_qte_dispo=0;
    public $sor_prix_achat;
    public $sor_prix_vente;
    public $sor_date;
    public $sor_observations;
    public $sor_motif="perte";
    public $current_unite;
    public $ar_unite=1;

    public function mount()
    {
        $this->sor_date = now()->format('Y-m-d');
    }
    // SURCHARGE : On ajoute la condition ar_qte > 0 pour les sorties
    public function updatedRechercheArticle($value)
    {
        if (empty($value)) {
            $this->isSearchingArticle = false;
            $this->article_id = '0';
            $this->current_article = null;
            return;
        }

        // Filtre spécifique à CreateSortie : uniquement les articles avec du stock
        $article = Article::where('gerer_stock', 1)
                          ->where('ar_qte', '>', 0) // <-- CONDITION AJOUTÉE
                          ->where(function($q) use ($value) {
                              $q->where('id', $value)
                                ->orWhere('ar_reference', $value)
                                ->orWhere('ar_codebarre', $value);
                          })
                          ->first();

        if ($article) {
            $this->isSearchingArticle = true;
            $this->article_id = $article->id;
            $this->current_article = $article;
        } else {
            $this->isSearchingArticle = false;
            $this->article_id = '0';
            $this->current_article = null;
        }
    }

    public function rules()
    {
        $rules = [];
        $rules["article_id"] = "required|not_in:0";
        $rules["sor_date"] = "date|required";
        $rules["sor_observations"] = "";
        $rules["sor_motif"] = "required";
        
        if ($this->ar_unite==1) {
            $rules["sor_qte"] = "integer|required|gt:0|lte:sor_qte_dispo";
        } else {
            $rules["sor_qte"] = "numeric|required|gt:0|lte:sor_qte_dispo";
        }
        return $rules;
    }

    public function store(Sortstock $sortie)
    {
        $this->validate();
        
        if ($this->sor_observations=='') {
            $this->sor_observations=$this->sor_motif;
        }

        try {
            $sortie->article_id = $this->article_id;
            $sortie->sor_qte = ($this->sor_qte !== '' && $this->sor_qte !== null) ? $this->sor_qte : 0;
            
            if (!$this->current_article) {
                 return redirect()->route('sorties.index')->with('danger', 'Article introuvable.');
            }

            $sortie->sor_prix_achat = $this->current_article->ar_prix_achat;
            $sortie->sor_prix_vente = 0;
            $sortie->sor_montant_t_achat = ($sortie->sor_qte) * ($this->current_article->ar_prix_achat);
            $sortie->sor_montant_t_vente = 0;
            $sortie->sor_date = $this->sor_date;
            $sortie->sor_motif = $this->sor_motif;
            $sortie->sor_observations = $this->sor_observations;
            $sortie->sor_saisi_par = Auth::user()->id;
            
            $this->current_article->ar_qte -= $sortie->sor_qte;
            $this->current_article->save();
            
            $sortie->save();
            
            $data="enregistrement de la sortie en stock id ".$sortie->id. " ";
            $model="App\Models\Sortstock";
            trace($data,$model);

            return redirect()->route('sorties.index')->with('success', __('La sortie est enregistrée'));
        } catch (Exception $e) {
            return redirect()->route('sorties.index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Le trait gère la recherche rapide de l'article

        if ($this->article_id == '0' || $this->article_id == null) {
            $this->current_article = null;
        }

        if ($this->current_article) {
            $this->sor_qte_dispo = $this->current_article->ar_qte;
            $this->current_unite = Unite::where('id', $this->current_article->ar_unite)->first();
            if ($this->current_unite) {
                $this->ar_unite = $this->current_unite->id;
            }
        } else {
            $this->sor_qte_dispo = 0;
        }
        
        $articlesList = Article::orderBy('id')
                                ->where('gerer_stock', '1')
                                ->where('ar_qte','>', '0')->get();
        return view('livewire.create-sortie', compact('articlesList'));
    }
}