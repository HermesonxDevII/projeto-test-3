<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class LoftLead extends Model
{
    protected $fillable = [
        'visit_id',
        'imovel_id',
        'lead_email',
        'broker_id',
        'virtual_room'
    ];
}
