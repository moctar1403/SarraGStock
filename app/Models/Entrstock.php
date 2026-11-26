<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrstock extends Model
{
    use HasFactory;
    protected $guarded = [''];
        // Relation avec l'article
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    // Relation avec le fournisseur (si ent_fournisseur = 0, la relation sera null)
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'ent_fournisseur');
    }
}
