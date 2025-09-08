<?php

namespace App\Models;

use App\Models\Agence;

use App\Models\Categorie;

use App\Models\Chauffeur;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
     protected $fillable = [
        'marque',
        'capacite',
        'immatriculation',
        'localisation',
        //'statut',
        'agence_id',
        'categorie_id',
        'chauffeur_id'
    ];

    // Accesseur pour faciliter l'utilisation des coordonnées
    public function getLocalisationAttribute($value)
    {
        return [
            'latitude' => $value->getLat(),
            'longitude' => $value->getLng()
        ];
    }
    // Mutateur pour stocker les coordonnées
    public function setLocalisationAttribute($value)
    {
        $this->attributes['localisation'] = DB::raw("POINT({$value['longitude']}, {$value['latitude']})");
    }

    // Relation avec Agence
    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    // Relation avec Catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Relation avec Chauffeur
    public function chauffeur()
    {
        return $this->belongsTo(Chauffeur::class);
    }

    // Relation avec Voyages
    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }
}
