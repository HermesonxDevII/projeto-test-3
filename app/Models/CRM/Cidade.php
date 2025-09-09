<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cidade extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    //relationships
    public function imoveis()
    {
        return $this->hasMany(Imovel::class, 'endereco_cidade_id');
    }

    //relationships
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }
}
