<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{

    use SoftDeletes;

    protected $connection = 'mysql_crm';

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'equipes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['nome', 'user_id', 'agencia_id'];

    public function gerente()
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    public function agencia()
    {
        return $this->belongsTo('App\Agencia', 'agencia_id')->with('diretor');
    }

    public function membros()
    {
        return $this->belongsToMany(Usuario::class, 'equipe_membros', 'equipe_id', 'user_id');
    }

    public function membros_dashboard()
    {
        return $this->belongsToMany('App\User', 'equipe_membros', 'equipe_id', 'user_id')->orderBy('username');
    }

    public function setUserIdAttribute($value)
    {
        if (!$value) {
            $this->attributes['user_id'] = null;
        } else {
            $this->attributes['user_id'] = $value;
        }
    }

    public function portais()
    {
        return $this->belongsToMany('App\IntegracaoPortal', 'integracao_portal_equipe', 'equipe_id', 'portal_id')->withPivot('cota');
    }
}
