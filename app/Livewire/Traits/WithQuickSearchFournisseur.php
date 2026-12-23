<?php

namespace App\Livewire\Traits;

use App\Models\Fournisseur;

trait WithQuickSearchFournisseur
{
    public $recherche_fournisseur;
    public $current_fournisseur;
    public $isSearchingFournisseur = false;

    public function updatedRechercheFournisseur($value)
    {
        if (empty($value)) {
            $this->isSearchingFournisseur = false;
            $this->fournisseur_id = null;
            $this->current_fournisseur = null;
            return;
        }

        $fournisseur = Fournisseur::where('id', $value)
                                    ->orWhere('four_tel', $value)
                                    ->orWhere('four_email', $value)
                                    ->first();

        if ($fournisseur) {
            $this->isSearchingFournisseur = true;
            $this->fournisseur_id = $fournisseur->id;
            $this->current_fournisseur = $fournisseur;
        } else {
            $this->isSearchingFournisseur = false;
            $this->fournisseur_id = null;
            $this->current_fournisseur = null;
        }
    }

    public function updatedFournisseurId($value)
    {
        if ($this->isSearchingFournisseur) {
            $this->isSearchingFournisseur = false;
            return;
        }

        $this->recherche_fournisseur = "";

        if (empty($value)) {
            $this->current_fournisseur = null;
        } else {
            $fournisseur = Fournisseur::find($value);
            if ($fournisseur) {
                $this->current_fournisseur = $fournisseur;
            }
        }
    }

    public function resetSearchFournisseur()
    {
        $this->recherche_fournisseur = "";
        $this->isSearchingFournisseur = false;
    }
}