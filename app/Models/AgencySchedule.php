<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'days',
        'opening',
        'closure',
        'agency_id'
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
