<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Launch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table    = 'launchs';
    public $timestamps = true;
    protected $fillable = [
        'property_crm_id',
        'name',
        'title',
        'top_imagem',
        'plant_description',
    ];

    //relationships
    public function launchGallery()
	{
		return $this->hasMany(LaunchGallery::class, 'launch_id', 'id');
	}

    public function plants()
	{
		return $this->hasMany(Plants::class, 'launch_id', 'id');
	}

    public function imovel()
	{
		return $this->belongsTo(CRM\Imovel::class, 'property_crm_id', 'id');
	}
}
