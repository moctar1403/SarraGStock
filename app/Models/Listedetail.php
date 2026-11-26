<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listedetail extends Model
{
    use HasFactory;
    public function articlePrincipal()
    {
        return $this->belongsTo(Article::class, 'lds_principal');
    }

    public function articleDetail()
    {
        return $this->belongsTo(Article::class, 'lds_detail');
    }
}
