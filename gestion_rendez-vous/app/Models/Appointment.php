<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'nom_patient',
        'telephone',
        'date_rdv',
        'heure_rdv',
        'motif'
    ];
}
