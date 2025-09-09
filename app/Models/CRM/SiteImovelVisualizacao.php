<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteImovelVisualizacao extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $table = 'site_imovel_visualizacoes';

    public $timestamps = ['created_at'];
    const UPDATED_AT = null;

    protected $fillable = [
        'imovel_id',
        'endereco_ip'
    ];

    //relationships
    public function imovel()
    {
        return $this->belongsTo(Imovel::class);
    } 
}
