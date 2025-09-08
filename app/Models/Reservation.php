<?php

namespace App\Models;

use App\Models\Client;

use App\Models\Voyage;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
     protected $fillable = [
        'date_reservation',
        'statut',
        'siege',
        'montant',
        'client_id',
        'voyage_id'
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
