<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_media_id',
        'media_id',
        'property_id',
        'name',
        'email',
        'phone',
        'obs',
        'fac_status_id',
        'user_id',
        'broker_id',
        'purpose_id',
        'lead_origin',
        'agency_id',
        'temperature',
        'request'
    ];
}
