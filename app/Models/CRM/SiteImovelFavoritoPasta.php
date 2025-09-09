<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiteImovelFavoritoPasta extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql_crm';

    protected $table = 'site_imovel_favorito_pastas';

    protected $fillable = [
        'nome',
        'site_user_id'
    ];

    //relationships
    public function imovelFavoritos()
    {
        return $this->hasMany(SiteImovelFavorito::class);
    }
}
