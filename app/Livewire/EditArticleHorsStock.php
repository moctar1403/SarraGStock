<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;
use App\Models\Categorie;
use Exception;

class EditArticleHorsStock extends Component
{
    // IL FAUT DECLARER LA PROPRIETE ICI
    public $article; 
    
    public $ar_reference;
    public $ar_lib;
    public $ar_description;
    public $ar_codebarre;
    public $ar_prix_vente;
    public $categorie_id;
    
    public $gerer_stock;

    public function mount(Article $article)
    {
        // On vérifie d'abord si l'article existe bien
        if (!$article) {
            abort(404, 'Article introuvable.');
        }

        // Sécurité : on vérifie que c'est bien un article hors stock
        if ($article->gerer_stock == 1) {
            abort(404, 'Cet article est géré en stock.');
        }

        $this->article = $article;
        
        $this->ar_reference = $this->article->ar_reference;
        $this->ar_lib = $this->article->ar_lib;
        $this->ar_description = $this->article->ar_description;
        $this->ar_codebarre = $this->article->ar_codebarre;
        $this->ar_prix_vente = $this->article->ar_prix_vente;
        $this->categorie_id = $this->article->categorie_id;
        
        // On fige la valeur d'origine
        $this->gerer_stock = $this->article->gerer_stock; 
    }

    public function rules()
    {
        $rules = [];
        $rules["ar_lib"] = "string|required|unique:articles,ar_lib,".$this->article->id;
        $rules["ar_description"] = "string|required"; 
        $rules["ar_prix_vente"] = "numeric|required|gt:0";
        
        // Pour le hors stock, la catégorie est obligatoire
        $rules["categorie_id"] = "required|exists:categories,id";
    
        // Référence et Code barre optionnels
        if ($this->ar_reference != '') {
            $rules["ar_reference"] = "string|unique:articles,ar_reference,".$this->article->id;
        }
        if ($this->ar_codebarre != '') {
            $rules["ar_codebarre"] = "integer|unique:articles,ar_codebarre,".$this->article->id;
        }
    
        return $rules;
    }

    public function store()
    {
        $article = Article::find($this->article->id);
        $this->validate();
        
        try {
            $dataToUpdate = [
                'ar_reference' => $this->ar_reference,
                'ar_codebarre' => $this->ar_codebarre,
                'ar_lib' => $this->ar_lib,
                'ar_description' => $this->ar_description,
                'ar_prix_vente' => $this->ar_prix_vente,
                'categorie_id' => $this->categorie_id !== '' ? $this->categorie_id : null,
            ];

            $article->update($dataToUpdate);
            return redirect()->route('articles.hors_stock.index')->with('success', __('Article Hors Stock mis à jour'));
        } catch (Exception $e) {
            return redirect()->route('articles.hors_stock.index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        $categoriesListe = Categorie::all();
        
        return view('livewire.edit-article-hors-stock', compact('categoriesListe'));
    }
}