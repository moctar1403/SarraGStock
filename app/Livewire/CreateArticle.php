<?php

namespace App\Livewire;

use App\Models\Unite;
use App\Models\Sunite;
use App\Models\Article;
use Livewire\Component;
use App\Models\Entrstock;
use Illuminate\Support\Facades\Auth;
use Exception;

class CreateArticle extends Component
{
    public $ar_reference="";
    public $ar_lib;
    public $ar_description="";
    public $ar_codebarre="";
    public $ar_qte = 0; 
    public $ar_qte_mini;
    public $ar_prix_vente;
    public $ar_prix_achat = 0;
    public $ar_prix_achat_total = 0;
    public $ar_unite;
    public $ar_unite2;
    public $ar_s_unite;
    public $ar_s_unite2;

    // NOUVEAU : Gérer la saisie (total ou unitaire)
    public $saisie_prix = 'total'; // 'total' ou 'unitaire'

    public function mount(){
        $this->ar_unite=1;
        $this->ar_s_unite=1;
        $this->ar_qte_mini=0;
    }

    public function rules()
    {
        $rules = [];
        $rules["ar_lib"] = "string|required|unique:articles,ar_lib";
        $rules["ar_description"] = "string";
        $rules["ar_prix_vente"] = "numeric|required|gt:0";
        $rules["ar_qte_mini"] = "integer|required|gte:0";
        
        // La quantité est toujours >= 0
        $rules["ar_qte"] = "numeric|required|gte:0";

        // Validation conditionnelle des prix d'achat
        if ($this->ar_qte > 0) {
            if ($this->saisie_prix == 'total') {
                $rules["ar_prix_achat_total"] = "numeric|required|gt:0";
            } else {
                $rules["ar_prix_achat"] = "numeric|required|gt:0";
            }
        } else {
            // Si quantité 0, on autorise n'importe quelle valeur
            $rules["ar_prix_achat_total"] = "nullable|numeric|min:0";
            $rules["ar_prix_achat"] = "nullable|numeric|min:0";
        }

        // Référence et code barre
        if ($this->ar_reference != '') {
            $rules["ar_reference"] = "string|unique:articles,ar_reference";
        }
        if ($this->ar_codebarre != '') {
            $rules["ar_codebarre"] = "integer|unique:articles,ar_codebarre";
        }
        
        return $rules;
    }

        public function store(Article $article, Entrstock $entree)
    {    
        $this->validate();
        
        try {
            $article->ar_reference = $this->ar_reference;
            $article->ar_lib = $this->ar_lib;
            $article->ar_description = $this->ar_description;
            $article->ar_codebarre = $this->ar_codebarre;
            
            $article->gerer_stock = 1;
            $article->ar_qte = $this->ar_qte;
            $article->ar_qte_mini = $this->ar_qte_mini;
            
            // CORRECTION ICI : Si le prix d'achat est vide, on met 0
            $article->ar_prix_achat = ($this->ar_prix_achat !== '' && $this->ar_prix_achat !== null) ? $this->ar_prix_achat : 0;
            
            $article->ar_unite = $this->ar_unite;
            $article->ar_prix_vente = $this->ar_prix_vente;
            $article->ar_saisi_par = Auth::user()->id;
            $article->save();

            // Tracing
            $data = "enregistrement de l'article id " . $article->id . " nom " . $article->ar_lib;
            $model = "App\Models\Article";
            trace($data, $model);

            // Création de l'entrée en stock UNIQUEMENT si la quantité est > 0
            if ($this->ar_qte > 0) {
                $entree->article_id = $article->id;
                $entree->ent_fournisseur = 0;
                $entree->ent_qte = $article->ar_qte;
                $entree->ent_prix_achat = $article->ar_prix_achat; // Utilise la valeur corrigée
                $entree->ent_prix_vente = $article->ar_prix_vente;
                $entree->ent_date = $article->created_at;
                $entree->ent_observations = "achat initial";
                $entree->ent_saisi_par = Auth::user()->id;
                $entree->save();
            }

            return redirect()->route('articles.index')->with('success', __('Article ajouté avec succès'));
        } catch (Exception $e) {
            return redirect()->route('articles.index')->with('danger', 'Il y a un problème : ' . $e->getMessage());
        }
    }

        public function render()
    {
        // On vérifie que la quantité est un nombre > 0 avant de diviser
        if (is_numeric($this->ar_qte) && (float)$this->ar_qte > 0) {
            if ($this->saisie_prix == 'total') {
                $this->ar_prix_achat = (float)$this->ar_prix_achat_total / (float)$this->ar_qte;
            } else {
                $this->ar_prix_achat_total = (float)$this->ar_prix_achat * (float)$this->ar_qte;
            }
        } else {
            // Si la quantité est 0 ou invalide, on évite la division par zéro
            $this->ar_prix_achat_total = 0;
        }

        $this->ar_unite2 = Unite::where('id', $this->ar_unite)->first();
        $this->ar_s_unite2 = Sunite::where('id', $this->ar_s_unite)->first();
        
        $unitesListe = Unite::all();
        $sunitesListe = Sunite::where('sunit_unite_id', $this->ar_unite)->get();

        return view('livewire.create-article', compact('unitesListe', 'sunitesListe'));
    }
}