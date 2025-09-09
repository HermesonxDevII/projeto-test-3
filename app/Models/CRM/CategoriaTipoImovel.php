<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaTipoImovel extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $table = "categorias_tipo_imovel";
}
