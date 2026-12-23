<?php

namespace App\Livewire\Traits;

use App\Models\Client;

trait WithQuickSearchClient
{
    public $recherche_client;
    public $current_client;
    public $isSearchingClient = false;

    // Déclenché quand on tape dans la recherche rapide
    public function updatedRechercheClient($value)
    {
        if (empty($value)) {
            $this->isSearchingClient = false;
            $this->client_id = null;
            $this->current_client = null;
            return;
        }

        $client = Client::where('id', $value)
                        ->orWhere('cli_tel', $value)
                        ->orWhere('cli_email', $value)
                        ->first();

        if ($client) {
            $this->isSearchingClient = true;
            $this->client_id = $client->id;
            $this->current_client = $client;
            // Si votre composant a une variable de situation client, décommentez :
            // $this->montant_actuel = $client->cli_situation;
        } else {
            $this->isSearchingClient = false;
            $this->client_id = null;
            $this->current_client = null;
        }
    }

    // Déclenché quand on sélectionne dans le <select>
    public function updatedClientId($value)
    {
        if ($this->isSearchingClient) {
            $this->isSearchingClient = false;
            return;
        }

        $this->recherche_client = "";

        if (empty($value)) {
            $this->current_client = null;
        } else {
            $client = Client::find($value);
            if ($client) {
                $this->current_client = $client;
            }
        }
    }

    // Déclenché au clic sur le <select>
    public function resetSearchClient()
    {
        $this->recherche_client = "";
        $this->isSearchingClient = false;
    }
}