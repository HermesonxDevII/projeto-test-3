<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LastroLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'number',
        'client_listing_id',
        'request',
        'status',
        'message_error'
    ];
}
