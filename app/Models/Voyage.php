<?php

namespace App\Models;

use App\Models\Bus;

use App\Models\Chauffeur;

use Illuminate\Database\Eloquent\Model;

class Voyage extends Model
{
   protected $fillable = [
        'no_ticket', // Ajouté ici
        'date_depart',
        'ville_depart',
        'ville_arrivee',
        'date_reservation',
        //'prix',
        'bus_id',
        'chauffeur_id',
        'client_id'
    ];

    // Génération automatique du numéro de ticket
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($voyage) {
            $voyage->no_ticket = 'TICK-' . strtoupper(Str::random(8));
        });
    }

    // Relations existantes...
    public function bus() {
        return $this->belongsTo(Bus::class);
    }
    
    public function chauffeur() {
        return $this->belongsTo(Chauffeur::class);
    }
}
