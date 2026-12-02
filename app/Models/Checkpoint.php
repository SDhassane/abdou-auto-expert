<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checkpoint extends Model
{
    protected $fillable = [
        'categorie_id',
        'nom',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}
