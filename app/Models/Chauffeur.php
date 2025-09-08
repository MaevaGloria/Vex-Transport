<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chauffeur extends Model
{
    protected $fillable = ['nom', 'contact'];

    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }
}
