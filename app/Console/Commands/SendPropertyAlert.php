<?php

namespace App\Console\Commands;

use App\Mail\PropertyAlert\PropertyAlertMail;
use App\Models\CRM\{Imovel, SiteImovelAlerta, TipoImovel};
use App\Models\User;
use App\Services\PropertyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendPropertyAlert extends Command
{
    protected $signature = 'property:send-alerts';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Iniciando verificação...');
        $this->newLine();

        foreach (SiteImovelAlerta::get() as $alert) {

            $properties = [];
   
            foreach ($this->getProperties($alert) as $property) {
                $property->first_image = null;
    
                if ($property->imovelFotos()->count() > 0) {
                    $property->first_image = $property->imovelFotos->first()->arquivo;
                }
        
                $property->valor_venda_ou_locacao = PropertyService::getPropertyPriceBasedOnFinalityFilter(
                    $property,
                    1
                );
        
                $properties[] = $property;
            }

            if (count($properties) === 0) {
                continue;
            }

            $alertUser = User::where('id', $alert->site_user_id)->first();

            if (!$alertUser) {
                continue;
            }

            $this->info('Enviando e-mail para ' . $alertUser->email);

            Mail::to($alertUser->email)->queue(new PropertyAlertMail(
                $properties,
                $alert->finalidade_id
            ));

            $alert->ultimo_envio = now()->format('Y-m-d H:i:s');
            $alert->save();
        }

        $this->newLine();
        $this->info('Concluído!');
    }

    private function getProperties(SiteImovelAlerta $alert)
    {
        $alertDate = $alert->ultimo_envio;

        if (is_null($alert->ultimo_envio)) {
            $alertDate = $alert->created_at;
        }

        $propertyTypes = TipoImovel::select('id')
            ->where('categoria_tipo_imovel_id', $alert->categoria_tipo_imovel_id)
            ->get();

        $properties = Imovel::disponivelNoSite()
            ->select(
                'id',
                'endereco_bairro_id',
                'endereco_cidade_id',
                'dormitorios',
                'wc',
                'salas',
                'vagas',
                'area_util',
                'valor_venda',
                'valor_locacao',
                'tipo_imovel_id',
                'finalidade_id'
            )
            ->where('created_at', '>=', $alertDate)
            ->where(function($query) use($alert) {
                $query
                    ->where('finalidade_id', $alert->finalidade_id)
                    ->orWhere('finalidade_id', 3);
            })
            ->whereIn('tipo_imovel_id', $propertyTypes);

        $alertCitiesIds = $alert->cidades()->pluck('cidade_id')->toArray();

        if (count($alertCitiesIds) > 0) {
            $properties->whereIn('endereco_cidade_id', $alertCitiesIds);
        }

        $alertDistrictsIds = $alert->bairros()->pluck('bairro_id')->toArray();

        if (count($alertDistrictsIds) > 0) {
            $properties->whereIn('endereco_bairro_id', $alertDistrictsIds);
        }

        $valueField = $alert->finalidade_id === 1 ? 'valor_venda' : 'valor_locacao';

        if ($alert->precomin) {
            if ($alert->incluir_iptu_e_cond) {
                $properties->whereRaw(
                    '('.$valueField.' + imoveis.valor_iptu + imoveis.valor_condominio) >= ?', [$alert->precomin]
                );
            } else {
                $properties->where($valueField, '>=', $alert->precomin);
            }
        }

        if ($alert->precomax) {
            if ($alert->incluir_iptu_e_cond) {
                $properties->whereRaw(
                    '('.$valueField.' + imoveis.valor_iptu + imoveis.valor_condominio) <= ?', [$alert->precomax]
                );
            } else {
                $properties->where($valueField, '<=', $alert->precomax);
            }
        }

        if ($alert->aceita_permuta === 1) {
            $properties->where('ACEITA_PERMUTA', 1);
        }

        if ($alert->tourvirtual === 1) {
            $properties->where('tourvirtual', 1);
        }

        if ($alert->vagas) {
            if ($alert->vagas == 5) {
                $properties->where('vagas', '>=', $alert->vagas);
            } else {
                $properties->where('vagas',  $alert->vagas);
            }
        }

        if ($alert->dormitorios){
            if ($alert->dormitorios == 5) {
                $properties->where('dormitorios', '>=', $alert->dormitorios);
            } else {
                $properties->where('dormitorios',  $alert->dormitorios);
            }
        }

        if ($alert->wc){
            if ($alert->wc == 5) {
                $properties->where('wc', '>=', $alert->wc);
            } else {
                $properties->where('wc',  $alert->wc);
            }
        }

        if ($alert->areamin) {
            $properties->where('area_util', '>=', $alert->areamin);
        }

        if ($alert->areamax) {
            $properties->where('area_util', '<=', $alert->areamax);
        }

        if ($alert->atributos()->count() > 0) {
            foreach ($alert->atributos()->pluck('id')->toArray() as $atributoId) {
                $properties->whereHas('Atributos', function($query) use ($atributoId){
                    $query->where('id', $atributoId);
                });
            }
        }

        if ($alert->proximidades) {
            foreach ($alert->proximidades_array as $proximidade) {
                $properties->whereNotNull($proximidade);
            }
        }

        return $properties->limit(5)->get();
    }
}
