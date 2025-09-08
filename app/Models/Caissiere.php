<?php

namespace App\Models;

use App\Models\Agence;

use Illuminate\Database\Eloquent\Model;

class Caissiere extends Model
{
    protected $fillable = [
        'nom',
        'contact',
        'agence_id'
    ];

    // Relation avec Agence
    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    // Relation avec Paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

}
