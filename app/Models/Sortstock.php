<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sortstock extends Model
{
    use HasFactory;
    protected $guarded = [''];
    // Relation avec l'article
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
