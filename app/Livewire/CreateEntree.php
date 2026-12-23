<?php

namespace App\Livewire;

use App\Livewire\Traits\WithQuickSearchArticle; // <-- IMPORT
use App\Livewire\Traits\WithQuickSearchFournisseur;
use App\Models\Unite;
use App\Models\Article;
use Livewire\Component;
use App\Models\Entrstock;
use App\Models\Methodevs;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\Auth;
use Exception;

class CreateEntree extends Component
{
    use WithQuickSearchArticle; // <-- TRAIT
    use WithQuickSearchFournisseur; // <-- TRAIT

    // public $article_id='0'; // <-- Géré par le trait
    // public $recherche_article; // <-- Géré par le trait
    // public $current_article=null; // <-- Géré par le trait
    // public $current_fournisseur=null; // <-- Géré par le trait
    public $fournisseur_id='0';
    
    public $ent_qte;
    public $ent_prix_achat=0;
    public $ent_prix_vente=0;
    public $ent_date;
    public $ent_observations;
    public $qute_actuelle=0;
    public $prix_achat_actuel=0;
    public $prix_vente_actuel=0;
    public $ar_lib="";
    public $current_unite;
    public $unite="";
    public $ar_unite=1;
    public $ar_prix_achat_total=0;

    public $saisie_prix = 'unitaire'; 

    public function mount(){
        $this->ent_date = now()->format('Y-m-d');
    }

    // La méthode updatedArticleId() est maintenant gérée par le trait.
    // On garde juste la logique de mise à jour des prix quand l'article change.
    // NOTE : On surcharge la méthode du trait pour ajouter notre logique.
    public function updatedArticleId($value)
    {
        // 1. On vide TOUJOURS la recherche lors d'une sélection manuelle
        //    (que ce soit un article ou l'option vide "-----")
        if (!$this->isSearchingArticle) {
            $this->recherche_article = "";
        }
        $this->isSearchingArticle = false;

        // 2. Si on a sélectionné l'option vide (0 ou '')
        if (empty($value) || $value == '0') {
            $this->current_article = null;
            $this->ar_lib = "";
            $this->qute_actuelle = 0;
            $this->prix_achat_actuel = 0;
            $this->prix_vente_actuel = 0;
            $this->ent_prix_achat = 0;
            $this->ent_prix_vente = 0;
            $this->ar_prix_achat_total = 0;
            $this->ar_unite = 1;
            $this->unite = "";
            return;
        }

        // 3. Sinon, on récupère l'article
        $article = Article::find($value);
        
        if ($article) {
            $this->current_article = $article;
            $this->ar_lib = $article->ar_lib;
            $this->qute_actuelle = $article->ar_qte;
            $this->prix_achat_actuel = $article->ar_prix_achat;
            $this->prix_vente_actuel = $article->ar_prix_vente;
            $this->ent_prix_achat = $article->ar_prix_achat;
            $this->ent_prix_vente = $article->ar_prix_vente;
            
            if ($this->ent_qte > 0) {
                $this->ar_prix_achat_total = $article->ar_prix_achat * $this->ent_qte;
            }
            
            $this->current_unite = Unite::where('id', $article->ar_unite)->first();
            if ($this->current_unite) {
                $this->ar_unite = $this->current_unite->id;
                $this->unite = $this->current_unite->unit_lib;
            }
        }
    }

    public function rules()
    {
        $rules = [];
        $rules["article_id"] = "required|not_in:0";
        $rules["ent_prix_vente"] = "numeric|required|gt:0";
        $rules["ent_date"] = "date|required";
        $rules["ent_observations"] = "";
        
        if ($this->ar_unite==1) {
            $rules["ent_qte"] = "integer|required|gt:0";
        } else {
            $rules["ent_qte"] = "numeric|required|gt:0";
        }

        if ($this->saisie_prix == 'total') {
            $rules["ar_prix_achat_total"] = "numeric|required|gt:0";
        } else {
            $rules["ent_prix_achat"] = "numeric|required|gt:0";
        }

        return $rules;
    }

    public function store(Entrstock $entree)
    {
        $this->validate();
        try {
            $entree->article_id = $this->article_id;
            $entree->ent_fournisseur = $this->fournisseur_id;
            $entree->ent_qte = ($this->ent_qte !== '' && $this->ent_qte !== null) ? $this->ent_qte : 0;
            $entree->ent_prix_achat = ($this->ent_prix_achat !== '' && $this->ent_prix_achat !== null) ? $this->ent_prix_achat : 0;
            $entree->ent_prix_vente = ($this->ent_prix_vente !== '' && $this->ent_prix_vente !== null) ? $this->ent_prix_vente : 0;
            $entree->ent_date = $this->ent_date;
            $entree->ent_observations = $this->ent_observations ? $this->ent_observations : "achat";
            $entree->ent_saisi_par = Auth::user()->id;
            
            $entree->save();
            
            Actualiser_PAA2($entree->article_id, $entree->ent_qte, $entree->ent_prix_achat, $entree->ent_prix_vente);
            
            $data = "enregistrement de l'entree en stock id " . $entree->id . " ";
            $model = "App\Models\Entrstock";
            trace($data, $model);

            if ($this->current_fournisseur) {
                $this->current_fournisseur->four_situation += $this->ar_prix_achat_total;
                $this->current_fournisseur->save();
            }
            
            return redirect()->route('entrees.index')->with('success', __("L'entrée est enregistrée"));
        } catch (Exception $e) {
            return redirect()->route('entrees.index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Le trait gère la recherche d'article et de fournisseur

        if ($this->article_id == '0' || $this->article_id == null) { 
            $this->current_article = null; 
        }
        if ($this->fournisseur_id == '0') { 
            $this->current_fournisseur = null; 
        }

        // CALCULS SÉCURISÉS
        if (is_numeric($this->ent_qte) && (float)$this->ent_qte > 0) {
            if ($this->saisie_prix == 'total') {
                $this->ent_prix_achat = (float)$this->ar_prix_achat_total / (float)$this->ent_qte;
            } else {
                $this->ar_prix_achat_total = (float)$this->ent_prix_achat * (float)$this->ent_qte;
            }
        }

        if($this->current_article){
            $this->ar_lib = $this->current_article->ar_lib;
            $this->qute_actuelle = $this->current_article->ar_qte;
            $this->prix_achat_actuel = $this->current_article->ar_prix_achat;
            $this->prix_vente_actuel = $this->current_article->ar_prix_vente;
            
            if ($this->ent_prix_achat == 0) $this->ent_prix_achat = $this->prix_achat_actuel;
            if ($this->ent_prix_vente == 0) $this->ent_prix_vente = $this->prix_vente_actuel;
        }

        if ($this->current_article) {
            $this->current_unite = Unite::where('id', $this->current_article->ar_unite)->first();
            $this->ar_unite = $this->current_unite->id;
            $this->unite = $this->current_unite->unit_lib;
        }
        
        $articlesList = Article::where('gerer_stock', '1')->orderBy('id')->get();
        $fournisseursList = Fournisseur::orderBy('id')->get();
        $mvs = Methodevs::where('mvs_active', '1')->first();

        return view('livewire.create-entree', compact('articlesList', 'fournisseursList', 'mvs'));
    }
}