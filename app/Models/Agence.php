<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agence extends Model
{
    protected $fillable = ['nom', 'ville', 'localisation'];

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

    // Relation avec les bus
    public function buses()
    {
        return $this->hasMany(Bus::class);
    }
}
