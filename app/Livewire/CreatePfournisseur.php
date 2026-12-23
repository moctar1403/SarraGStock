<?php

namespace App\Livewire;

use App\Livewire\Traits\WithQuickSearchFournisseur; // <-- IMPORT AJOUTÉ
use App\Models\Fournisseur;
use App\Models\Operat;
use App\Models\Methode;
use App\Models\Payfournisseur;
use Livewire\Component;
use Exception;

class CreatePfournisseur extends Component
{
    use WithQuickSearchFournisseur; // <-- TRAIT AJOUTÉ

    public $fournisseur_id;
    // public $current_fournisseur; // <-- SUPPRIMÉ (géré par le trait)
    // public $recherche_fournisseur; // <-- SUPPRIMÉ (géré par le trait)
    public $current_methode;
    public $credit_methode;
    public $montant_actuel = 0;
    public $fpay_type_p;
    public $fpay_montant;
    public $montant_total = 0;
    public $fpay_frais = 0;
    public $fpay_date;

    public function mount(){
        $this->fpay_date = now()->format('Y-m-d');
    }

    public function rules()
    {
        $rules = [];
        $rules["fournisseur_id"] = 'required|min:1';
        $rules["fpay_montant"] = "required|numeric|min:1";
        $rules["fpay_type_p"] = 'required';
        $rules["fpay_date"] = 'required|date';
        return $rules;
    }

    public function messages(): array
    {
        return [
            'fournisseur_id.required' => __("Séléctionner un fournisseur"),
        ];
    }

    public function store()
    {
        $this->validate();
        try {
            $paiement = new Payfournisseur();
            $paiement->fournisseur_id = $this->current_fournisseur->id;
            $paiement->type_operation = 'paiement';
            $paiement->fpay_montant = $this->fpay_montant;
            $paiement->fpay_frais = $this->fpay_frais;
            $paiement->fpay_type_p = $this->fpay_type_p;
            $paiement->fpay_date = $this->fpay_date;
            $paiement->save();

            $data = "enregistrement du paiement id " . $paiement->id . " ";
            $model = "App\Models\Payfournisseur";
            trace($data, $model);

            $this->current_fournisseur->four_situation -= (float)$this->fpay_montant;
            $this->current_fournisseur->save();
            $this->montant_total = (float)$this->fpay_montant;

            $this->current_methode->meth_solder -= $this->montant_total;
            $this->current_methode->save();

            Operat::create([
                'operat_meth_id' => $this->current_methode->id,
                'operat_vent_id' => '0',
                'operat_tr_id' => '0',
                'operat_pa_cli_id' => '0',
                'operat_pa_four_id' => $paiement->id,
                'operat_montant' => ($this->montant_total) * -1,
            ]);

            return redirect()->route('tiers.fournisseurs.pindex')->with('success', __('Le paiement est enregistré'));
        } catch (Exception $e) {
            return redirect()->route('tiers.fournisseurs.pindex')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Si un ID est sélectionné mais que current_fournisseur n'est pas chargé (géré par le trait en principe)
        if ($this->fournisseur_id && !$this->current_fournisseur) {
            $this->current_fournisseur = Fournisseur::find($this->fournisseur_id);
        }
        
        // On met à jour le montant actuel si le fournisseur est sélectionné
        if ($this->current_fournisseur) {
            $this->montant_actuel = $this->current_fournisseur->four_situation;
        }

        $this->current_methode = Methode::where('id', $this->fpay_type_p)->first();
        $this->credit_methode = Methode::where('meth_nom', 'like', '%credit%')->first();
        
        $fournisseursList = Fournisseur::where('id', '!=', '0')->orderBy('id')->get();
        $methodesList = Methode::where('meth_active', '>', '0')
                                ->where('meth_nom', 'not like', '%credit%')
                                ->get();
                                
        return view('livewire.create-pfournisseur', compact('fournisseursList', 'methodesList'));
    }
}