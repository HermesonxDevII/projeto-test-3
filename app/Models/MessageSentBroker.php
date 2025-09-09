<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageSentBroker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'number',
        'lead_number',
        'broker_id',
        'property_id',
        'broker_id',
        'team_id',
        'manager_id',
        'fac_id',
        'body',
        'origin',
        'type',
        'status',
        'error_description',
        'channel'
    ];
}
