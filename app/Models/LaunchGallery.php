<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaunchGallery extends Model
{
    use HasFactory;

    protected $table    = 'launch_gallery';
    public $timestamps = false;
    protected $fillable = [
        'launch_id','image'
    ];

    public function launch()
    {
        return $this->belongsTo(Launch::class);
    }

    public function getShowLinkAttribute(){
        return url(imageView($this->image));
    }

}
