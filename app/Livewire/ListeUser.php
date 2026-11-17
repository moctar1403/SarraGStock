<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Vente;
use App\Models\Caisse;
use Livewire\Component;
use Livewire\WithPagination;
use App\Livewire\Traits\WithDelete;

class ListeUser extends Component
{
    use WithPagination;
    use WithDelete {
        delete as protected traitDelete;
    }

    // --- ACTION SUSPENDRE ---
    public function confirmDeactivate($id)
    {
        $this->deleteId = $id;
        $user = User::find($id);
        
        if ($user) {
            $this->dispatch('open-suspend-modal', [
                'message' => __('Êtes-vous sûr de vouloir suspendre l\'utilisateur :name ?', ['name' => $user->name])
            ]);
        }
    }

    public function deactivate()
    {
        $user = User::find($this->deleteId);
        
        if (!$user) {
            return redirect('users')->with('danger', __('Utilisateur introuvable.'));
        }

        if (in_array($user->id, [1, 2])) {
            return redirect('users')->with('danger', __('Impossible de suspendre ce compte administrateur principal.'));
        }

        $user->update(['is_active' => false]);
        
        $data = "Suspension de l'utilisateur " . $user->name;
        $model = "App\Models\User";
        trace($data, $model); 
        
        $this->reset('deleteId');
        return redirect('users')->with('success', __('Utilisateur suspendu avec succès.'));
    }

    // --- ACTION RÉACTIVER ---
    public function confirmActivate($id)
    {
        $this->deleteId = $id;
        $user = User::find($id);
        
        if ($user) {
            $this->dispatch('open-activate-modal', [
                'message' => __('Êtes-vous sûr de vouloir réactiver l\'utilisateur :name ?', ['name' => $user->name])
            ]);
        }
    }

    public function activate()
    {
        $user = User::find($this->deleteId);
        
        if ($user) {
            $user->update(['is_active' => true]);
            
            $data = "Réactivation de l'utilisateur " . $user->name;
            $model = "App\Models\User";
            trace($data, $model); 
        }
        
        $this->reset('deleteId');
        return redirect('users')->with('success', __('Utilisateur réactivé avec succès.'));
    }

    // --- ACTION SUPPRIMER ---
    public function delete()
    {
        $user = User::find($this->deleteId);
         
        if (!$user) {
            return redirect('users')->with('danger', __('Utilisateur introuvable.'));
        }

        if (in_array($user->id, [1, 2])) {
            $data = "Tentative de suppression d'un compte protégé : " . $user->name;
            $model = "App\Models\User";
            trace($data, $model); 
            
            return redirect('users')->with('danger', __('Impossible de supprimer ce compte administrateur principal.'));
        }

        $hasSales = Vente::where('ve_saisi_par', $user->id)->exists();
        $hasCaisses = Caisse::where('user_id', $user->id)->exists();

        if ($hasSales || $hasCaisses) {
            return redirect('users')->with('danger', __('Cet utilisateur possède un historique. Veuillez le suspendre au lieu de le supprimer.'));
        }

        $data = "Suppression de l'utilisateur " . $user->name;
        $model = "App\Models\User";
        trace($data, $model);   
        
        $user->delete();
        
        $this->reset('deleteId');
        return redirect('users')->with('success', __('Utilisateur supprimé avec succès'));
    }

    public function render()
    {
        $users = User::orderBy('name')->get();
        return view('livewire.liste-user', compact('users'));
    }
}