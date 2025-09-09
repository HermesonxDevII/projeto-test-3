<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteImovelFavorito extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $table = 'site_imovel_favoritos';

    public $timestamps = ['created_at'];
    const UPDATED_AT = null;

    protected $fillable = [
        'site_user_id',
        'imovel_id',
        'site_imovel_favorito_pasta_id'
    ];
}
