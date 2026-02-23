<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reparation extends Model
{
    protected $fillable = [
        'technicien_id',
        'vehicule_id',
        'objet_reparation',
        'date',
        'duree_main_oeuvre',
    ];
}
