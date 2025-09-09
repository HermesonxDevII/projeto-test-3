<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantGallery extends Model
{
    use HasFactory;

    protected $table    = 'plant_gallery';
    public $timestamps = false;
    protected $fillable = [
        'plant_id',
        'image',
        'subtitle'
    ];

    public function plantGallery()
    {
        return $this->belongsTo(PlantGallery::class);
    }

}
