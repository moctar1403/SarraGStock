<?php

namespace App\Livewire;

use App\Models\EncaissementFournisseur;
use App\Models\Fournisseur;
use App\Models\Methode;
use App\Models\Operat;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Livewire\Traits\WithDelete;

#[Layout('layouts.app')]
class ListeEncaissement extends Component
{
    use WithPagination;
    
    use WithDelete {
        delete as protected traitDelete;
    }

    public $search = '';

    public function delete()
    {
        $encaissement = EncaissementFournisseur::find($this->deleteId);
        
        if (!$encaissement) {
            return redirect()->route('tiers.fournisseurs.encaisse_index')->with('danger', __('Encaissement introuvable.'));
        }

        // 1. Mise à jour du fournisseur (on annule l'encaissement)
        $fournisseur = Fournisseur::find($encaissement->fournisseur_id);
        if ($fournisseur) {
            $fournisseur->four_situation -= $encaissement->enc_montant;
            $fournisseur->save();
        }

        // 2. Mise à jour de la méthode de paiement (on retire l'argent)
        $methode = Methode::find($encaissement->enc_type_p);
        if ($methode) {
            $methode->meth_solder -= $encaissement->enc_montant;
            $methode->save();
        }

        // 3. Suppression des opérations de trésorerie liées
        $operats = Operat::where('operat_pa_four_id', '=', $encaissement->id)->get();
        foreach ($operats as $value) {
            $value->delete();
        }

        // 4. Suppression de l'encaissement
        $encaissement->delete();

        return redirect()->route('tiers.fournisseurs.encaisse_index')->with('success', __('Encaissement supprimé.'));
    }

    public function render()
    {
        // On utilise la nouvelle table via le modèle EncaissementFournisseur
        $query = EncaissementFournisseur::with(['fournisseur', 'methode']);

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->whereHas('fournisseur', function($sub) {
                    $sub->where('four_nom', 'like', '%' . $this->search . '%');
                })
                ->orWhere('enc_montant', 'like', '%' . $this->search . '%')
                ->orWhere('enc_date', 'like', '%' . $this->search . '%')
                ->orWhereHas('methode', function($sub) {
                    $sub->where('meth_nom', 'like', '%' . $this->search . '%');
                });
            });
        }

        $encaissements = $query->orderByDesc('updated_at')->paginate(10);

        return view('livewire.liste-encaissement', compact('encaissements'));
    }
}