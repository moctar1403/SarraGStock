<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Darticle extends Model
{
    use HasFactory;
    // Relation avec l'article principal
    public function articlePrincipal()
    {
        return $this->belongsTo(Article::class, 'dar_principal');
    }
    // Relation avec l'article de détail 
    public function articleDetail()
    {
        return $this->belongsTo(Article::class, 'dar_detail');
    }
}
