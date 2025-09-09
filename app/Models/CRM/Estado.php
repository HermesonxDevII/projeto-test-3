<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    //relationships
    public function cidades()
    {
        return $this->hasMany(Cidade::class, 'estado_id');
    }
}
