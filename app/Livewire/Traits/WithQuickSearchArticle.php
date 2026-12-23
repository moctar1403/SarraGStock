<?php

namespace App\Livewire\Traits;

use App\Models\Article;

trait WithQuickSearchArticle
{
    public $recherche_article;
    public $article_id = '0';
    public $current_article;
    public $isSearchingArticle = false;

    // Déclenché quand on tape dans la recherche rapide
    public function updatedRechercheArticle($value)
    {
        if (empty($value)) {
            $this->isSearchingArticle = false;
            $this->article_id = '0';
            $this->current_article = null;
            return;
        }

        // On filtre uniquement les articles gérés en stock
        $article = Article::where('gerer_stock', 1)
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

    // Déclenché quand on sélectionne dans le <select>
    public function updatedArticleId($value)
    {
        // Si la modification vient de la recherche rapide, on ne vide pas la recherche
        if ($this->isSearchingArticle) {
            $this->isSearchingArticle = false;
            return;
        }

        // Sinon (sélection manuelle), on vide le champ de recherche
        $this->recherche_article = "";

        // On met à jour l'article courant
        if (empty($value) || $value == '0') {
            $this->current_article = null;
        } else {
            $article = Article::find($value);
            if ($article) {
                $this->current_article = $article;
            }
        }
    }

    // Déclenché au clic sur le <select>
    public function resetSearchArticle()
    {
        $this->recherche_article = "";
        $this->isSearchingArticle = false;
    }
}