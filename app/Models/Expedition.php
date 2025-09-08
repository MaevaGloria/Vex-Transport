<?php

namespace App\Models; 

use App\Models\Client;

use App\Models\Voyage;

use Illuminate\Database\Eloquent\Model;

class Expedition extends Model
{
    protected $fillable = [
        'reference',
        'poids',
        'prix',
        'adresse_depart',
        'adresse_arrivee',
        'date_expedition',
        'statut',
        'client_id',
        'voyage_id',
        'mode_paiement_id',
        'bus_id'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function voyage()
    {
        return $this->belongsTo(Voyage::class);
    }
}
