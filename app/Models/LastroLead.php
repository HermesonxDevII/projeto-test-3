<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LastroLead extends Model
{
    protected $fillable = [
        'lastro_id',
        'origin',
        'name',
        'email',
        'number',
        'link',
        'portal_listing_id',
        'client_listing_id',
        'created_at',
        'conversation_summary',
        'conversation_history',
        'transaction_type'
    ];

    public $timestamps = false;
}
