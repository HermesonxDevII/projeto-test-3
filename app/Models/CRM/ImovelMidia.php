<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImovelMidia extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql_crm';

    protected $fillable = [
        'finalidade_id',
        'usuario_id',
        'tipo_midia_id',
    ];

    //relationships
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
