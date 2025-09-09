<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteImovelDescartado extends Model
{
    use HasFactory;

    protected $connection = 'mysql_crm';

    protected $table = 'site_imovel_descartados';

    public $timestamps = ['created_at'];
    const UPDATED_AT = null;

    protected $fillable = [
        'site_user_id',
        'imovel_id',
    ];
}
