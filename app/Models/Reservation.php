<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'telephone',
        'ville',
        'voiture',
        'date_souhaitee',
        'pack_id',
        'total', 
        'statut',
    ];
}