<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
     protected $fillable = ['nom', 'email', 'contact', 'adresse'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function expeditions()
    {
        return $this->hasMany(Expedition::class);
    }
}
