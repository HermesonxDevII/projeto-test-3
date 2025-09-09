<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImovelFoto extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql_crm';
}
