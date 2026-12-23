<?php

namespace App\Livewire;

use App\Models\Fournisseur;
use App\Models\Entrstock;
use App\Models\Payfournisseur;
use App\Models\EncaissementFournisseur;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class DetailsFournisseur extends Component
{
    public $fournisseur;
    public $entrees;
    public $paiements;
    public $encaissements;
    public $historique;

    public function mount($id)
    {
        $this->fournisseur = Fournisseur::findOrFail($id);

        // 1. On récupère les entrées en stock
        $this->entrees = Entrstock::where('ent_fournisseur', $this->fournisseur->id)->get();

        // 2. On récupère les paiements (ancienne table Payfournisseur)
        $this->paiements = Payfournisseur::where('fournisseur_id', $this->fournisseur->id)
                                         ->where('type_operation', 'paiement')
                                         ->get();

        // 3. On récupère les encaissements (nouvelle table)
        $this->encaissements = EncaissementFournisseur::where('fournisseur_id', $this->fournisseur->id)->get();

        // 4. On fusionne et on trie par date décroissante
        $this->historique = collect()
            ->merge($this->entrees->map(fn($e) => [
                'date' => $e->created_at,
                'type' => 'Entrée en stock',
                'montant' => $e->ent_qte * $e->ent_prix_achat,
                'ref' => 'Entrée #' . $e->id,
                'color' => 'red'
            ]))
            ->merge($this->paiements->map(fn($p) => [
                'date' => $p->created_at,
                'type' => 'Paiement',
                'montant' => $p->fpay_montant,
                'ref' => 'Paiement #' . $p->id,
                'color' => 'green'
            ]))
            ->merge($this->encaissements->map(fn($e) => [
                'date' => $e->created_at,
                'type' => 'Encaissement',
                'montant' => -$e->enc_montant, // Négatif pour indiquer que le fournisseur nous a donné de l'argent
                'ref' => 'Encaissement #' . $e->id,
                'color' => 'blue'
            ]))
            ->sortByDesc('date');
    }

    public function render()
    {
        return view('livewire.details-fournisseur');
    }
}