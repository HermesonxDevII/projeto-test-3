<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacPlantaoVirtual extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';
    protected $table = 'fac_plantao_virtual';
}
