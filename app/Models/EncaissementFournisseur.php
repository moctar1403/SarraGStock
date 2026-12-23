<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EncaissementFournisseur extends Model
{
    use HasFactory;

    protected $table = 'encaissement_fournisseurs';

    protected $fillable = [
        'fournisseur_id',
        'enc_montant',
        'enc_type_p',
        'enc_date',
    ];

    // Relation avec le fournisseur
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    // Relation avec la méthode de paiement
    public function methode()
    {
        return $this->belongsTo(Methode::class, 'enc_type_p');
    }
}