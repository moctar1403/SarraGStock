<?php

namespace App\Livewire;

use App\Models\Unite;
use App\Models\Article;
use Livewire\Component;
use App\Models\Darticle;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Exception;

class CreateDarticle extends Component
{
    public $dar_principal = '0';
    public $recherche_article;
    public $current_article1 = null;

    // Mode : 'nouveau' ou 'existant'
    public $mode_creation = 'nouveau'; 

    // Champs pour le NOUVEL article de détail (si mode = 'nouveau')
    public $ar_lib;
    public $ar_reference = "";
    public $ar_description= "";
    public $ar_codebarre = "";
    public $ar_qte_mini=0;
    public $ar_prix_vente;

    // Champ pour l'article EXISTANT (si mode = 'existant')
    public $dar_detail_existant = '0';
    
    // Quantité de l'article détail par unité d'article principal
    public $dar_qte;

    public function clickArticle(){
        $this->recherche_article = "";
    }

    public function rules()
    {
        $rules = [
            'dar_principal' => 'required|gt:0',
            'dar_qte' => 'required|numeric|gt:0',
        ];

        if ($this->mode_creation === 'nouveau') {
            $rules['ar_lib'] = 'required|string|max:255|unique:articles,ar_lib';
            $rules['ar_description'] = 'string';
            $rules['ar_qte_mini'] = 'numeric';
            $rules['ar_prix_vente'] = 'required|numeric|gt:0';
            $rules['ar_reference'] = 'nullable|string|unique:articles,ar_reference';
            $rules['ar_codebarre'] = 'nullable|integer|unique:articles,ar_codebarre';
        } else {
            $rules['dar_detail_existant'] = 'required|gt:0|different:dar_principal';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'dar_principal.gt' => __("L'article principal est requis"),
            'dar_principal.required' => __("L'article principal est requis"),
            'ar_lib.required' => __("Le libellé de l'article de détail est requis"),
            'ar_lib.unique' => __("Ce nom d'article existe déjà"),
            'ar_prix_vente.required' => __("Le prix de vente est obligatoire"),
            'ar_prix_vente.gt' => __("Le prix de vente doit être supérieur à 0"),
            'dar_detail_existant.gt' => __("L'article de détail est requis"),
            'dar_detail_existant.different' => __("L'article de détail ne peut pas être le même que l'article principal"),
            'dar_qte.required' => __("La quantité de détail est requise"),
            'dar_qte.gt' => __("La quantité doit être supérieure à 0"),
        ];
    }

        public function store()
    {
        $this->validate();

        try {
            $articleDetailId = null;

            // Récupérer l'ID de l'unité "Article de détail"
            $uniteDetail = Unite::where('unit_lib', 'like', '%détail%')->first();
            $idUniteDetail = $uniteDetail ? $uniteDetail->id : 5;

            if ($this->mode_creation === 'nouveau') {
                // Création de l'article
                $articleDetail = new Article();
                $articleDetail->ar_lib = $this->ar_lib;
                $articleDetail->ar_description = $this->ar_description;
                $articleDetail->ar_reference = $this->ar_reference;
                $articleDetail->ar_codebarre = $this->ar_codebarre;
                
                $articleDetail->ar_qte_mini = ($this->ar_qte_mini !== '' && $this->ar_qte_mini !== null) ? $this->ar_qte_mini : 0;
                $articleDetail->ar_prix_vente = ($this->ar_prix_vente !== '' && $this->ar_prix_vente !== null) ? $this->ar_prix_vente : 0;
                
                $articleDetail->ar_unite = $idUniteDetail; 
                
                $articleDetail->ar_qte = 0; 
                $articleDetail->ar_prix_achat = 0;
                $articleDetail->gerer_stock = 1; 
                $articleDetail->ar_saisi_par = Auth::id();
                $articleDetail->save();
                
                $articleDetailId = $articleDetail->id;
            } else {
                // SÉLECTION D'UN ARTICLE EXISTANT
                $articleDetailId = $this->dar_detail_existant;
                
                // ON CHANGE SON UNITÉ POUR "ARTICLE DE DÉTAIL"
                $existingArticle = Article::find($articleDetailId);
                if ($existingArticle) {
                    $existingArticle->ar_unite = $idUniteDetail;
                    $existingArticle->save();
                }
            }

            // Création de la liaison (Darticle)
            $darticle = new Darticle();
            $darticle->dar_principal = $this->dar_principal;
            $darticle->dar_detail = $articleDetailId;
            $darticle->dar_qte = ($this->dar_qte !== '' && $this->dar_qte !== null) ? $this->dar_qte : 0;
            $darticle->save();

            $data = "Création de la configuration d'article de détail id " . $articleDetailId . " avec l'article principal id " . $this->dar_principal;
            $model = "App\Models\Darticle";
            trace($data, $model);
            
            return redirect()->route('darticles.index')->with('success', __('La configuration détail article est enregistrée'));     
        } catch (Exception $e) {
            return redirect()->route('darticles.index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        if (!empty($this->recherche_article)){
            $this->dar_principal = $this->recherche_article;
        }
        
        $this->current_article1 = Article::where('id', $this->dar_principal)
                                        ->orWhere('ar_reference', $this->dar_principal)
                                        ->orWhere('ar_codebarre', $this->dar_principal)
                                        ->first();
                                        
        if ($this->current_article1){
            $this->dar_principal = $this->current_article1->id;
        }                                
        
        if ($this->dar_principal == '0') {
            $this->current_article1 = null;
        }

        // Articles principaux (qui ne sont pas déjà des détails)
        $articlesList = Article::where('gerer_stock', 1)
                                ->whereNotIn('id', function($query) {
                                    $query->select('dar_detail')->from('darticles');
                                })
                                ->orderBy('id')
                                ->get();

        // Articles de détail EXISTANTS (qui ne sont pas déjà liés)
        $articlesDetailExistants = Article::where('gerer_stock', 1)
                                ->whereNotIn('id', function($query) {
                                    $query->select('dar_detail')->from('darticles');
                                })
                                ->where('id', '!=', $this->dar_principal)
                                ->orderBy('id')
                                ->get();

        return view('livewire.create-darticle', compact('articlesList', 'articlesDetailExistants'));
    }
}