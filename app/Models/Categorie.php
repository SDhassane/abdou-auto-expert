<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'nom',
        'nombre_points',
        'description',
    ];

    public function checkpoints()
    {
        return $this->hasMany(Checkpoint::class);
    }
}
