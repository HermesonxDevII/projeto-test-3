<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bairro extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    //relationships
    public function imoveis()
    {
        return $this->hasMany(Imovel::class, 'endereco_bairro_id');
    }

    public function cidade()
    {
        return $this->belongsTo(Cidade::class);
    }
}
