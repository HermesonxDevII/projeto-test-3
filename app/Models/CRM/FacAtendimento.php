<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacAtendimento extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $fillable = [
        'tipo_midia_id',
        'midia_id',
        'imovel_id',
        'nome',
        'email',
        'telefone',
        'obs',
        'fac_status_id',
        'user_id',
        'corretor_id',
        'finalidade_id'
    ];

    //relationships
    public function imovel()
    {
        return $this->belongsTo(Imovel::class);
    }

    public function midia()
    {
        return $this->belongsTo(Midia::class);
    }
}
