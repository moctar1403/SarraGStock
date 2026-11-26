<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Categorie;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Exception;

#[Layout('layouts.app')]
class CreateArticleHorsStock extends Component
{
    public $ar_lib;
    public $ar_description= "";
    public $ar_reference = "";
    public $ar_codebarre = "";
    public $ar_prix_vente;
    public $categorie_id;

    public function rules()
    {
        $rules = [
            'ar_lib' => 'string|required|unique:articles,ar_lib',
            'ar_description' => 'string',
            'ar_prix_vente' => 'numeric|required|gt:0',
            'categorie_id' => 'required|exists:categories,id',
        ];

        // Mêmes règles que votre ancien composant pour la référence et le code-barre
        if ($this->ar_reference != '') {
            $rules["ar_reference"] = "string|unique:articles,ar_reference";
        }
        if ($this->ar_codebarre != '') {
            $rules["ar_codebarre"] = "integer|unique:articles,ar_codebarre";
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'ar_lib.unique' => 'Ce nom d\'article existe déjà.',
            'ar_lib.required' => 'Le libellé est obligatoire.',
            'ar_prix_vente.required' => 'Le prix de vente est obligatoire.',
            'ar_prix_vente.numeric' => 'Le prix de vente doit être un nombre.',
            'ar_prix_vente.gt' => 'Le prix de vente doit être supérieur à 0.',
            'categorie_id.required' => 'La catégorie est obligatoire.',
        ];
    }

    public function store()
    {
        $this->validate();

        try {
            Article::create([
                'ar_lib' => $this->ar_lib,
                'ar_description' => $this->ar_description,
                'ar_reference' => $this->ar_reference, // On garde la valeur (ou "")
                'ar_codebarre' => $this->ar_codebarre, // On garde la valeur (ou "")
                'ar_unite' => 1,           
                'ar_qte' => 0,           
                'ar_qte_mini' => 0,      
                'ar_prix_achat' => 0,    
                'ar_prix_vente' => $this->ar_prix_vente,
                'categorie_id' => $this->categorie_id,
                'gerer_stock' => 0,      
                'ar_saisi_par' => Auth::id(),
            ]);

            session()->flash('success', __('Article Hors Stock créé avec succès.'));
            return redirect()->route('articles.hors_stock.index');

        } catch (Exception $e) {
            session()->flash('danger', 'Erreur : ' . $e->getMessage());
        }
    }

    public function render()
    {
        $categoriesList = Categorie::all();
        
        return view('livewire.create-article-hors-stock', compact('categoriesList'));
    }
}