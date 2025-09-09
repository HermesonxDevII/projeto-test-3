<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoImovel extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $table = "tipos_imovel";

    public function categoriaTipoImovel()
    {
        return $this->belongsTo(CategoriaTipoImovel::class, 'categoria_tipo_imovel_id', 'id');
    }
}
