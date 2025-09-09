<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadConvertedFac extends Model
{
    use HasFactory;
    protected $fillable = [
        'property_id',
        'number',
        'email',
        'origin',
        'fac_id',
    ];
}
