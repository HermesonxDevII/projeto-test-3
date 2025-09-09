<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class LoftToken extends Model
{

    protected $fillable = [
        'access_token',
        'expires_at',
        'environment'
    ];

}
