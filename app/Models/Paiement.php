<?php

namespace App\Models;

use App\Models\ModePaiement;

use App\Models\Caissiere;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = ['montant', 'date_paiement', 'mode_paiement_id', 'caissiere_id', 'client_id'];

    public function modePaiement()
    {
        return $this->belongsTo(ModePaiement::class);
    }

    public function caissiere()
    {
        return $this->belongsTo(Caissiere::class);
    }
}
