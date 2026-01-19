<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventAttendee extends Model
{
    protected $fillable = [
        'participant_profile',
        'name',
        'cpf',
        'phone',
        'city_name',
        'state_uf',
        'city_ibge_code',
        'responsible_tech',
        'label_printed',
    ];

    protected $casts = [
        'label_printed' => 'boolean',
        'city_ibge_code' => 'integer',
    ];
}






































