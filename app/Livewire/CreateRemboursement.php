<?php

namespace App\Livewire;

use App\Livewire\Traits\WithQuickSearchClient; // <-- IMPORT AJOUTÉ
use App\Models\Client;
use App\Models\Methode;
use App\Models\Operat;
use App\Models\Remboursement;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Exception;

#[Layout('layouts.app')]
class CreateRemboursement extends Component
{
    use WithQuickSearchClient; // <-- TRAIT AJOUTÉ

    public $client_id;
    // public $current_client; // <-- SUPPRIMÉ (géré par le trait)
    public $rem_type_p;
    public $rem_montant;
    public $rem_date;
    // public $recherche_client; // <-- SUPPRIMÉ (géré par le trait)
    public $credit_methode;

    public function mount(){
        $this->rem_date = now()->format('Y-m-d');
        $this->credit_methode = Methode::where('meth_nom', 'like', '%credit%')->first();
    }

    public function rules()
    {
        return [
            'client_id' => 'required|min:1',
            'rem_montant' => 'required|numeric|min:1',
            'rem_type_p' => 'required',
            'rem_date' => 'required|date',
        ];
    }

    public function store(Remboursement $remboursement)
    {
        $this->validate();

        try {
            $remboursement->client_id = $this->current_client->id;
            $remboursement->rem_montant = $this->rem_montant;
            $remboursement->rem_type_p = $this->rem_type_p;
            $remboursement->rem_date = $this->rem_date;
            $remboursement->save();

            // 1. Le client a reçu de l'argent, donc sa situation augmente 
            $this->current_client->cli_situation += (float)$this->rem_montant;
            $this->current_client->save();

            // 2. On retire l'argent de la caisse
            $methode = Methode::find($this->rem_type_p);
            $methode->meth_solder -= (float)$this->rem_montant;
            $methode->save();

            //actualisation du solde réel de la méthode credit
            $this->credit_methode->meth_solder += (float)$this->rem_montant;
            $this->credit_methode->save();
            
            // 3. On enregistre l'opération de trésorerie (sortie d'argent)
            Operat::create([
                'operat_meth_id' => $this->rem_type_p,
                'operat_vent_id' => 0,
                'operat_tr_id' => 0,
                'operat_pa_cli_id' => 0,
                'operat_pa_four_id' => 0,
                'operat_re_id' => $remboursement->id,
                'operat_montant' => -$this->rem_montant, // Négatif car c'est une sortie
            ]);

            return redirect()->route('remboursements.index')->with('success', __('Remboursement enregistré avec succès.'));
        } catch (Exception $e) {
            return redirect()->route('remboursements.index')->with('danger', 'Un problème est rencontré : ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Les lignes de recherche rapide ont été supprimées car gérées par le Trait

        // On affiche TOUS les clients (sauf l'ID 0) pour pouvoir leur donner un crédit
        $clientsList = Client::where('id', '!=', '0')
                            ->orderBy('id')
                            ->get();

        $methodesList = Methode::where('meth_active', '>', '0')
                                ->where('meth_nom', 'not like', '%credit%')
                                ->get();

        return view('livewire.create-remboursement', compact('clientsList', 'methodesList'));
    }
}