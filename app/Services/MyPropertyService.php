<?php

namespace App\Services;

use App\Models\CRM\{Imovel, FacAtendimento, SiteImovelVisualizacao};
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class MyPropertyService
{
    public static function userHasProperties(User $user)
    {
        return Imovel::query()
            ->where('proprietario_email', $user->email)
            ->exists();
    }

    public static function getUserProperties(User $user)
    {
        if (!$user->has_my_properties_permission) {
            return [];
        }

        $cacheKey = 'my-properties-' . $user->id;

        return Cache::remember($cacheKey, 60, function() use($user) {
            return Imovel::query()
                ->where('proprietario_email', $user->email)
                ->with(
                    'imovelFotos:imovel_id,arquivo',
                    'atributos:nome',
                    'cidade:id,nome,uf',
                    'bairro:id,nome'
                )
                ->select(
                    'imoveis.id',
                    'endereco_bairro_id',
                    'endereco_cidade_id',
                    'dormitorios',
                    'wc',
                    'salas',
                    'vagas',
                    'area_util',
                    'valor_venda',
                    'valor_locacao',
                    'categoria_tipo_imovel',
                    'tipo_imovel_id',
                    'tourvirtual',
                    'NOME_METRO_1',
                    'NOME_ESCOLA_1',
                    'NOME_ONIBUS_1',
                    'SHOPPING_NOME1',
                    'NOME_CICLO_1',
                    'NOME_HOSPITAL_1',
                    'FEIRA_NOME_1',
                    'PARQUE_1',
                    'NOME_CLUBE_1',
                )
                ->get()
                ->map(function($property) {
                    $property->valor_venda_ou_locacao = PropertyService::getPropertyPrice(
                        $property->valor_venda,
                        $property->valor_locacao,
                        $property->finalidade_id
                    );
            
                    $proximities = PropertyService::getPropertyProximities($property);

                    $property->cidade_nome = $property->cidade()->first()->nome ?? 'NÃO INFORMADO';
                    $property->bairro_nome = $property->bairro()->first()->nome ?? 'NÃO INFORMADO';
            
                    $property->proximidades = array_slice($proximities, 0, 3);
                    $property->possui_mais_de_3_proximidades = count($proximities) > 3;
                    
                    return $property;
                });
        });
    }

    public static function getMyPropertiesPageInfo(User $user, $userHasProperties = false)
    {
        $title = '';
        $description = '';

        if (!$userHasProperties) {
            $title = 'Não encontramos imóveis vinculados ao seu e-mail!';
            $description = 'Caso você realmente tenha um imóvel disponível para venda ou aluguel em uma das nossas agências,
            entre em contato com o seu corretor e peça para atualizar seu cadastro.';
        }

        if ($userHasProperties && !$user->has_my_properties_permission) {
            $title = 'Encontramos seu imóvel em nossa base de dados!';
            $description = 'Por favor, clique no botão abaixo, você receberá um link de confirmação por email. Após essa confirmação seu imóvel será exibido na plataforma.';
        }

        return [
            'title' => $title,
            'description' => $description
        ];
    }

    public static function getMyPropertiesViewsCount(User $user)
    {
        return SiteImovelVisualizacao::query()
            ->whereHas('imovel', function($query) use($user) {
                $query->where('proprietario_email', $user->email);
            })
            ->count();
    }

    public static function getMyPropertiesContactsCount(User $user)
    {
        return FacAtendimento::query()
            ->whereHas('imovel', function($query) use($user) {
                $query->where('proprietario_email', $user->email);
            })
            ->where('tipo_midia_id', 29)
            ->where('midia_id', 19)
            ->count();
    }
}