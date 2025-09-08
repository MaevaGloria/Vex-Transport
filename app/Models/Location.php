<?php

namespace App\Models;

use App\Models\Client;

use App\Models\Bus;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['date_debut', 'date_fin', 'prix_total', 'client_id', 'bus_id'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}
