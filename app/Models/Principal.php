<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Principal extends Model
{
    use HasFactory;

    protected $table = 'principal';

    protected $fillable = [
        'nom_cognoms',
        'num_llicencia',
        'edat',
        'pes',
        'altura',
        'data_naixement',
        'arma',
        'categoria',
        'club',
        'ranquing_nacional',
        'actiu',
        'punts_federacio',
    ];
}