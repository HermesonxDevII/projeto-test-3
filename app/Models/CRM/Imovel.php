<?php

namespace App\Models\CRM;

use App\Services\PropertyService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Traits\Slug;

class Imovel extends Model
{
    use HasFactory, Slug;

    protected $fillable = [
        'ACEITA_PERMUTA'
    ];

    protected $connection = 'mysql_crm';

    protected $table = 'imoveis';

    protected $appends = [
        'categoria_tipo_imovel_nome'
    ];

    //relationships
    public function imovelFotos()
    {
        return $this->hasMany(ImovelFoto::class, 'imovel_id', 'id');
    }

    public function atributos()
    {
        return $this->belongsToMany(Atributo::class, 'imovel_atributos', 'imovel_id', 'atributo_id');
    }

    public function imovelMidia()
    {
        return $this->hasMany(ImovelMidia::class, 'imovel_id');
    }

    public function agencia()
    {
        return $this->belongsTo(Agencia::class, 'agencia_id', 'id');
    }

    public function cidade()
    {
        return $this->belongsTo(Cidade::class, 'endereco_cidade_id', 'id');
    }

    public function bairro()
    {
        return $this->belongsTo(Bairro::class, 'endereco_bairro_id', 'id');
    }

    public function categoriaTipoImovel()
    {
        return $this->belongsTo(CategoriaTipoImovel::class, 'categoria_tipo_imovel', 'id');
    }

    public function tipoImovel()
    {
        return $this->belongsTo(TipoImovel::class, 'tipo_imovel_id', 'id');
    }

    public function visualizacoes()
    {
        return $this->hasMany(SiteImovelVisualizacao::class);
    }

    //scopes
    public function scopeDisponivelNoSite($query, $finalityId = null)
    {
        //filtro de mídias COM whereHas
        // $query->whereHas('imovelMidia', function($query) use($finalityId) {
        // 	$query->where('imovel_midias.tipo_midia_id', 29);

        // 	if (!is_null($finalityId)) {
        // 		$query->where('imovel_midias.finalidade_id', $finalityId);
        // 	}
        // })

        //filtro de mídias SEM whereHas
        $query
            ->select('imoveis.*')
            ->whereIn('imoveis.id', function ($query) use ($finalityId) {
                $query
                    ->from('imovel_midias')
                    ->where('imovel_midias.tipo_midia_id', 29)
                    ->whereNull('imovel_midias.deleted_at');

                if (!is_null($finalityId)) {
                	$query
                        ->from('imovel_midias')
                        ->where('finalidade_id', $finalityId);
                }

                $query->select('imovel_midias.imovel_id');
            })
            ->where(function ($query) {
                $query->where('valor_locacao', '<>', 0)->orWhere('valor_venda', '<>', 0);
            })
            ->where('imoveis.imovel_status_id', '=', 4)
            // ->where('imoveis.updated_at', '>=', (\Carbon\Carbon::now()->subDays(181)))
            // ->where(function ($query) {
            //     $query // ->where('imoveis.updated_at', '>=', (\Carbon\Carbon::now()->subDays(180)))
            //         ->where(
            //             [
            //                 [DB::raw('YEAR(created_at)'), '=', 2021],
            //                 ['imoveis.updated_at', '<=', (\Carbon\Carbon::now()->subDays(180))]
            //             ]
            //         )->orWhere('imoveis.updated_at', '>=', (\Carbon\Carbon::now()->subDays(181)));
            // })
            // ->leftJoin('imovel_historico', function ($join) {
            //     $join->on('imovel_historico.imovel_id', '=', 'imoveis.id')
            //         ->whereRaw('imovel_historico.id = (SELECT MAX(id) FROM imovel_historico WHERE imovel_historico.imovel_id = imoveis.id)');
            // })
            // ->whereDate('imovel_historico.created_at', '>=', \Carbon\Carbon::now()->subDays(180))
            ->whereIn('situacao_id', [51, 52])
            ->whereNotNull('sitesync');
    }

    public function scopeSemDescartados($query)
    {
        if (auth()->check()) {
            $query->whereNotIn('imoveis.id', function ($query) {
                $query
                    ->from('site_imovel_descartados')
                    ->where('site_user_id', auth()->user()->id)
                    ->select('imovel_id');
            });
        }
    }

    //accessors
    public function getShowLinkAttribute()
    {
        $slugInfo = PropertyService::getPropertySlugInfo($this);

        return trim(route('site.properties.show', Slug::slugify($slugInfo) . '-' . $this->id), '-');
    }

    public function getTituloImovelAttribute()
    {
        return PropertyService::selectedPropertyTitle($this);
    }

    public function getCategoriaTipoImovelNomeAttribute()
    {
        return $this->tipoImovel->categoriaTipoImovel->nome ?? 'NÃO INFORMADO';
    }

    public function getTipoImovelNomeAttribute()
    {
        return $this->tipoImovel->nome ?? 'NÃO INFORMADO';
    }
}
