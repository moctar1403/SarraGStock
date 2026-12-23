<?php

namespace App\Livewire;

use App\Livewire\Traits\WithQuickSearchFournisseur; // <-- IMPORT AJOUTÉ
use App\Models\Fournisseur;
use App\Models\Methode;
use App\Models\Operat;
use App\Models\EncaissementFournisseur;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Exception;

#[Layout('layouts.app')]
class CreateEncaissementFournisseur extends Component
{
    use WithQuickSearchFournisseur; // <-- TRAIT AJOUTÉ

    public $fournisseur_id;
    // public $current_fournisseur; // <-- SUPPRIMÉ (géré par le trait)
    // public $recherche_fournisseur; // <-- SUPPRIMÉ (géré par le trait)
    public $enc_type_p;
    public $enc_montant;
    public $enc_date;

    public function mount(){
        $this->enc_date = now()->format('Y-m-d');
    }

    public function rules()
    {
        return [
            'fournisseur_id' => 'required|min:1',
            'enc_montant' => 'required|numeric|min:1',
            'enc_type_p' => 'required',
            'enc_date' => 'required|date',
        ];
    }

    public function store()
    {
        $this->validate();

        try {
            // 1. Enregistrement de l'encaissement
            $encaissement = EncaissementFournisseur::create([
                'fournisseur_id' => $this->current_fournisseur->id,
                'enc_montant' => $this->enc_montant,
                'enc_type_p' => $this->enc_type_p,
                'enc_date' => $this->enc_date,
            ]);

            // 2. Mise à jour de la situation du fournisseur
            $this->current_fournisseur->four_situation += (float)$this->enc_montant;
            $this->current_fournisseur->save();

            // 3. Mise à jour de la caisse
            $methode = Methode::find($this->enc_type_p);
            $methode->meth_solder += (float)$this->enc_montant;
            $methode->save();

            // 4. Enregistrement de l'opération de trésorerie
            Operat::create([
                'operat_meth_id' => $this->enc_type_p,
                'operat_vent_id' => 0,
                'operat_tr_id' => 0,
                'operat_pa_cli_id' => 0,
                'operat_pa_four_id' => $encaissement->id,
                'operat_montant' => $this->enc_montant,
            ]);

            return redirect()->route('tiers.fournisseurs.encaisse_index')->with('success', __('Encaissement fournisseur enregistré avec succès.'));
        } catch (Exception $e) {
            return redirect()->route('tiers.fournisseurs.encaisse_index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        // La recherche rapide est gérée par le trait
        
        $fournisseursList = Fournisseur::where('id', '!=', '0')
                            ->orderBy('id')
                            ->get();

        $methodesList = Methode::where('meth_active', '>', '0')
                                ->where('meth_nom', 'not like', '%credit%')
                                ->get();

        return view('livewire.create-encaissement-fournisseur', compact('fournisseursList', 'methodesList'));
    }
}