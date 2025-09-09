<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Agency extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'agency_crm_id',
        'name',
        'photo',
        'address',
        'whatsapp',
        'email'
    ];

    //relationships
    public function departments()
    {
        return $this->hasMany(AgencyDepartment::class);
    }
    
    public function schedules()
    {
        return $this->hasMany(AgencySchedule::class);
    }

    //accessors
    public function getPhotoAttribute($value)
    {
        if ($value) {
            return Storage::disk('public')->url($value);
        }
    }

    public function getWhatsappCleanAttribute()
    {
        if ($this->whatsapp) {
            return cleanMask($this->whatsapp, ['(', ')', '-', ' ']);
        }
    }
}
