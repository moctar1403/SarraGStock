<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;
use App\Models\Categorie;
use Exception;

class EditArticleHorsStock extends Component
{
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
        if (!$article) {
            abort(404, 'Article introuvable.');
        }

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
        
        $this->gerer_stock = $this->article->gerer_stock; 
    }

    public function rules()
    {
        $rules = [];
        $rules["ar_lib"] = "string|required|unique:articles,ar_lib,".$this->article->id;
        $rules["ar_description"] = "string"; 
        $rules["ar_prix_vente"] = "numeric|required|gt:0";
        $rules["categorie_id"] = "required|exists:categories,id";
    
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
                // SÉCURITÉ : On force à 0 si vide
                'ar_prix_vente' => ($this->ar_prix_vente !== '' && $this->ar_prix_vente !== null) ? $this->ar_prix_vente : 0,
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