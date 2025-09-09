<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plants extends Model
{
    use HasFactory;
    
    protected $table    = 'plants';
    public $timestamps = false;
    protected $fillable = [
        'launch_id','title'
    ];

    public function launch()
    {
        return $this->belongsTo(Launch::class);
    }

    public function plantGallery()
	{
		return $this->hasMany(PlantGallery::class, 'plant_id', 'id');
	}

}
