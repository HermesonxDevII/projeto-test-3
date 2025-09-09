<?php

namespace App\Services;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\CRM\{
    Bairro,
    Imovel,
    SiteImovelVisualizacao,
    TipoImovel,
    CategoriaTipoImovel,
    Cidade,
    SiteImovelDescartado,
    SiteImovelFavorito,
    SiteImovelFavoritoPasta
};
use App\Models\{User, Launch};
use Illuminate\Support\Facades\Cache;
use App\Traits\Slug;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PropertyService
{
    public static function getSitePropertiesListData(Request $request)
    {
        $cacheKey = http_build_query($request->except('_', 'limit'));

        $finalityId = $request->finalidade_id;

        $data = Cache::remember($cacheKey, 60, function () use ($request, $finalityId, $cacheKey) {

            // Log::info('CACHE MISS - Função: getSitePropertiesListData - Chave: ' . $cacheKey);

            $launchs = DB::table('launchs')->where('status', 1)->whereNull('deleted_at')->pluck('property_crm_id')->toArray();
            $launchs = implode(', ', $launchs);

            $query = Imovel::disponivelNoSite($request->finalidade_id)
                ->semDescartados()
                ->with(
                    'imovelFotos:imovel_id,arquivo',
                    'atributos:nome',
                    'cidade:id,nome,uf',
                    'bairro:id,nome',
                    // 'categoriaTipoImovel:id,nome'
                    // 'tipoImovel.categoriaTipoImovel:id,nome'
                )
                ->select(
                    'imoveis.id',
                    'imoveis.ACEITA_PERMUTA',
                    'endereco_bairro_id',
                    'endereco_cidade_id',
                    'dormitorios',
                    // 'suites',
                    'wc',
                    'salas',
                    'vagas',
                    'area_util',
                    'area_terreno',
                    'valor_venda',
                    'valor_locacao',
                    'valor_condominio',
                    'valor_iptu',
                    'valor_promo',
                    'descricao_completa',
                    // 'agencia_id',
                    'imoveis.created_at',
                    'imoveis.updated_at',
                    'categoria_tipo_imovel',
                    'tipo_imovel_id',
                    'imoveis.finalidade_id',
                    'tourvirtual',
                    'NOME_METRO_1',
                    'NOME_ESCOLA_1',
                    'NOME_ONIBUS_1',
                    'SHOPPING_NOME1',
                    'NOME_CICLO_1',
                    'NOME_HOSPITAL_1',
                    'FEIRA_NOME_1',
                    'PARQUE_1',
                    'NOME_CLUBE_1'
                );

            if ($request->has('id')) {
                $query->where('imoveis.id', $request->id);
            }

            if ($request->has('location')) {
                $locations = $request->input('location');

                if (in_array('district_65335', $locations)) {

                    $districtsToAdd = ['district_8028', 'district_63632'];
                    $locations = array_merge($locations, $districtsToAdd);

                    $locations = array_unique($locations);
                }

                $query->where(function ($query) use ($locations) {
                    foreach ($locations as $location) {
                        $locationField = null;
                        $locationId = null;

                        if (is_string($location)) {
                            $locationParts = explode('_', $location);

                            if (isset($locationParts[0]) && isset($locationParts[1])) {
                                $locationField = $locationParts[0] === 'district' ? 'endereco_bairro_id' : 'endereco_cidade_id';
                                $locationId = $locationParts[1];
                            }
                        } elseif (is_array($location) && isset($location['type'], $location['value'])) {
                            $locationField = $location['type'] === 'district' ? 'endereco_bairro_id' : 'endereco_cidade_id';
                            $locationId = $location['value'];
                        }

                        if ($locationField && $locationId) {
                            $query->orWhere($locationField, $locationId);
                        }
                    }
                });
            }

            if ($request->has('tipo_imovel_id')) {

                $tipos_imovel_id = $request->input('tipo_imovel_id');

                if (is_array($tipos_imovel_id)) {
                    $tipos = [];

                    foreach ($tipos_imovel_id as $tipo_imovel_id) {
                        if ($tipo_imovel_id == 15) {
                            $tipos[] = [35, 38, 39];
                        } else {
                            $tipos[] = TipoImovel::select('id')
                                ->where('categoria_tipo_imovel_id', $tipo_imovel_id)
                                ->get()
                                ->pluck('id')
                                ->toArray();
                        }
                    }

                    $tiposMerged = array_merge(...$tipos);

                    $query->whereIn('tipo_imovel_id', $tiposMerged);
                }
            }


            if ($request->has('finalidade_id') and $request->input('finalidade_id') != 3) {
                $finalidade = $request->input('finalidade_id');
                $query->whereIn('imoveis.finalidade_id',  [$request->input('finalidade_id'), 3]);
            } else {
                $finalidade = 3;
            }

            $fieldValue = 'valor_locacao';
            if ($finalidade == 2) {
                $query->where('valor_locacao', '!=', 0);
                $query->whereNotNull('valor_locacao');
            }

            if ($finalidade == 1) {
                $fieldValue = 'valor_venda';
                $query->where('valor_venda', '!=', 0);
                $query->whereNotNull('valor_venda');
            }

            if ($request->has('precomin')) {
                $valorMin = str_replace(',', '.', str_replace('.', '', $request->input('precomin')));
            }

            if ($request->has('precomax')) {
                $valorMax = str_replace(',', '.', str_replace('.', '', $request->input('precomax')));
            }

            if ($finalidade == 3) {

                $query->whereIn('imoveis.finalidade_id', [1, 2, 3]);

                if (!empty($valorMin)) {
                    if ($request->has('incluir_iptu_e_cond')) {
                        $query->whereRaw('(valor_venda + imoveis.valor_iptu + imoveis.valor_condominio) >= ?', [$valorMin]);
                        $query->whereRaw('(valor_locacao + imoveis.valor_iptu + imoveis.valor_condominio) >= ?', [$valorMin]);
                    } else {
                        $query->where('valor_venda', '>=', $valorMin);
                        $query->Where('valor_locacao', '>=', $valorMin);
                    }
                }

                if (!empty($valorMax)) {
                    if ($request->has('incluir_iptu_e_cond')) {
                        if ($valorMax) {
                            $query->whereRaw('(valor_venda + imoveis.valor_iptu + imoveis.valor_condominio) <= ?', [$valorMax]);
                            $query->whereRaw('(valor_locacao + imoveis.valor_iptu + imoveis.valor_condominio) <= ?', [$valorMax]);
                        } else {
                            $query->whereRaw('(valor_venda + imoveis.valor_iptu + imoveis.valor_condominio) <= (SELECT MAX(valor_venda) FROM  imoveis)');
                            $query->whereRaw('(valor_locacao + imoveis.valor_iptu + imoveis.valor_condominio) <= (SELECT MAX(valor_locacao) FROM  imoveis)');
                        }
                    } else {
                        $query->where('valor_venda', '<=', $valorMax ?: '(SELECT MAX(valor_venda) FROM  imoveis)');
                        $query->where('valor_locacao', '<=', $valorMax ?: '(SELECT MAX(valor_locacao) FROM  imoveis)');
                    }
                }
            }

            if ($finalidade != 3) {
                if (!empty($valorMin)) {
                    if ($request->has('incluir_iptu_e_cond')) {
                        $query->whereRaw('(' . $fieldValue . ' + imoveis.valor_iptu + imoveis.valor_condominio) >= ?', [$valorMin]);
                    } else {
                        $query->where($fieldValue, '>=', $valorMin);
                    }
                }

                if (!empty($valorMax)) {
                    if ($request->has('incluir_iptu_e_cond')) {
                        $query->whereRaw('(' . $fieldValue . ' + imoveis.valor_iptu + imoveis.valor_condominio) <= ?', [$valorMax]);
                    } else {
                        $query->where($fieldValue, '<=', $valorMax);
                    }
                }
            }

            if ($request->has('vagas')) {
                $query->where(function ($q) use ($request) {
                    $q->whereIn('vagas', (array) $request->input('vagas'));

                    if (in_array('5', (array) $request->input('vagas'))) {
                        $q->orWhere('vagas', '>=', 5);
                    }
                });
            }

            if ($request->has('dormitorios')) {
                $query->where(function ($q) use ($request) {
                    $q->whereIn('dormitorios', (array) $request->input('dormitorios'));

                    if (in_array('5', (array) $request->input('dormitorios'))) {
                        $q->orWhere('dormitorios', '>=', 5);
                    }
                });
            }

            if ($request->has('wc')) {
                $query->where(function ($q) use ($request) {
                    $q->whereIn('wc', (array) $request->input('wc'));

                    if (in_array('5', (array) $request->input('wc'))) {
                        $q->orWhere('wc', '>=', 5);
                    }
                });
            }

            if (($request->has('areamin')) && ($request->has('areamax'))) {
                $query->whereBetween('area_util', [$request->input('areamin'), $request->input('areamax')]);
            }

            if (($request->has('areamin')) && (!$request->has('areamax'))) {
                $query->where('area_util', '>=', $request->input('areamin'));
            }

            if (($request->has('areamax')) && (!$request->has('areamin'))) {
                $query->where('area_util', '<=', $request->input('areamax'));
            }

            if ($request->input('features')) {
                $features = $request->input('features');
                if (is_array($features)) {
                    foreach ($features as $feature) {
                        $query->whereHas('Atributos', function ($query) use ($feature) {
                            $query->where('id', $feature);
                        });
                    }
                }
            }

            if ($request->has('proximidades')) {
                $query->where(function ($query) use ($request) {
                    foreach ($request->input('proximidades') as $proximidade) {
                        $query->whereNotNull($proximidade);
                    }
                });
            }

            if ($request->has('video_360')) {
                $query->whereNotNull('tourvirtual');
            }

            if ($request->has('drone')) {
                $query->whereNotNull('youtubeurl');
            }

            if ($request->has('aceita_permuta')) {
                $query->where('ACEITA_PERMUTA', 1);
            }

            if ($request->has('sortby')) {
                if ($finalidade != 3) {
                    if ($request->input('sortby') == 'b_preco') {
                        $query->orderBy($fieldValue, 'asc');
                    } else if ($request->input('sortby') == 'a_preco') {
                        $query->orderBy($fieldValue, 'desc');
                    }
                }

                if ($finalidade == 3) {
                    if ($request->input('sortby') == 'b_preco') {
                        $query->orderBy('valor_venda', 'asc');
                        $query->orderBy('valor_locacao', 'asc');
                    } else if ($request->input('sortby') == 'a_preco') {
                        $query->orderBy('valor_venda', 'desc');
                        $query->orderBy('valor_locacao', 'desc');
                    }
                }

                if ($request->input('sortby') == 'most_visited') {
                    if ($launchs != '') {
                        $query
                            ->addSelect(DB::raw("IF(imoveis.id IN ($launchs), '1', '0') AS 'priority'"))
                            ->orderBy('priority', 'desc');
                    }

                    $query
                        ->withCount('visualizacoes')
                        ->orderByRaw("CASE
                            WHEN valor_promo <> '0.00' AND valor_promo IS NOT NULL AND CAST(valor_promo AS DECIMAL(10, 2)) < CAST($fieldValue AS DECIMAL(10, 2)) THEN 0
                                ELSE 1
                            END, CAST(valor_promo AS DECIMAL(10, 2)) DESC")
                        ->orderBy('visualizacoes_count', 'desc');
                }

                if ($request->input('sortby') == 'most_recent') {
                    if ($launchs != '') {
                        $query
                            ->addSelect(DB::raw("IF(imoveis.id IN ($launchs), '1', '0') AS 'priority'"))
                            ->orderBy('priority', 'desc');
                    }

                    $query
                        ->orderByRaw("CASE
                            WHEN valor_promo <> '0.00' AND valor_promo IS NOT NULL AND CAST(valor_promo AS DECIMAL(10, 2)) < CAST($fieldValue AS DECIMAL(10, 2)) THEN 0
                                ELSE 1
                            END, CAST(valor_promo AS DECIMAL(10, 2)) DESC")
                        ->orderBy('updated_at', 'desc');
                }
            } else {
                $query->orderBy('imoveis.updated_at', 'desc');
            }

            /* Imóvel destacado no CMS - Comentado para ver como ficará o funcionamento */
            // $query->orderBy('imoveis.destaque', 'desc');

            return $query
                ->paginate(10)
                ->through(function ($property) use ($finalityId) {
                    $property->valor_venda_ou_locacao = Self::getPropertyPriceBasedOnFinalityFilter($property, $finalityId);
                    $property->proximities = Self::getPropertyProximities($property);

                    if ($property->finalidade_id == 1) {
                        $property->aceita_permuta_manual = $property->ACEITA_PERMUTA;
                    }

                    $isLaunch = Launch::where('property_crm_id', $property->id)->where('status', 1)->first();
                    if ($isLaunch) {
                        $property->show_route = Self::getPropertyLaunchShowURL($property);
                        $imagens = [];
                        if ($isLaunch->launchGallery) {
                            foreach ($isLaunch->launchGallery as  $image) {
                                array_push($imagens, $image->show_link);
                            }
                        }
                        $property->imagens_lancamento = $imagens;
                    } else {
                        $property->show_route = Self::getPropertyShowURL($property, $finalityId);
                    }

                    return $property;
                });
        });

        $userIsAuthAndIsSiteUser = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');
        $authUser = $userIsAuthAndIsSiteUser ? auth()->user() : null;

        return $data->through(function ($property) use ($userIsAuthAndIsSiteUser, $authUser) {
            $property->favorite_route_store = false;
            $property->favorite_route_destroy = false;
            $property->trash_route_store = false;
            $property->trash_route_destroy = false;
            $property->hasFavorited = false;

            if ($userIsAuthAndIsSiteUser) {
                $property->favorite_route_store = route('properties.favorites.store', $property->id);
                $property->favorite_route_destroy = route('properties.favorites.destroy', $property->id);
                $property->trash_route_store = route('properties.trashed.store', $property->id);
                $property->trash_route_destroy = route('properties.trashed.destroy', $property->id);
                $property->hasFavorited = Self::propertyIsFavoritedByUser($property, $authUser);
            }

            return $property;
        });
    }

    public static function getSitePropertiesTradeListData(Request $request)
    {
        $cacheKey = http_build_query($request->except('_', 'limit'));

        $imoveis = [
            115987,
            353999,
            315495,
            913133,
            76451,
            289707,
            403704,
            909774,
            137732,
            334354,
            367658,
            396931,
            399345,
            388821,
            381159,
            911370,
            358360,
            382638,
            370449,
            360283,
            908438,
            396202,
            358360,
            913517,
            370415,
            403921,
            140747,
            399654,
            913383,
            912989,
            274871,
            403967,
            386075,
            304302,
            908093,
            911057,
            914026,
            913606,
            335036,
            132169,
            350857,
            911868,
            911654,
            307820,
            403175,
            378963,
            123219,
            396614,
            915055,
            913650,
            913085,
            911332,
            908425,
            908735,
            399052,
            385410,
            272196,
            172337,
            399588,
            127431,
            908622
        ];

        $data = Cache::remember($cacheKey, 60, function () use ($imoveis) {

            $query = Imovel::with(
                'imovelFotos:imovel_id,arquivo',
                'atributos:nome',
                'cidade:id,nome,uf',
                'bairro:id,nome',
                // 'categoriaTipoImovel:id,nome'
                // 'tipoImovel.categoriaTipoImovel:id,nome'
            )
                ->select(
                    'imoveis.id',
                    'endereco_bairro_id',
                    'endereco_cidade_id',
                    'dormitorios',
                    // 'suites',
                    'wc',
                    'salas',
                    'vagas',
                    'area_util',
                    'valor_venda',
                    'valor_locacao',
                    'valor_condominio',
                    'valor_iptu',
                    'valor_promo',
                    'descricao_completa',
                    // 'agencia_id',
                    'imoveis.created_at',
                    'imoveis.updated_at',
                    'categoria_tipo_imovel',
                    'tipo_imovel_id',
                    'imoveis.finalidade_id',
                    'tourvirtual',
                    'NOME_METRO_1',
                    'NOME_ESCOLA_1',
                    'NOME_ONIBUS_1',
                    'SHOPPING_NOME1',
                    'NOME_CICLO_1',
                    'NOME_HOSPITAL_1',
                    'FEIRA_NOME_1',
                    'PARQUE_1',
                    'NOME_CLUBE_1'
                );

            return $query->whereIn('id', $imoveis)->get()
                ->map(function ($property) {
                    $property->proximities = Self::getPropertyProximities($property);
                    $property->valor_venda_ou_locacao = $property->valor_venda;

                    $isLaunch = Launch::where('property_crm_id', $property->id)->where('status', 1)->first();
                    if ($isLaunch) {
                        $property->show_route = Self::getPropertyLaunchShowURL($property);
                        $imagens = [];
                        if ($isLaunch->launchGallery) {
                            foreach ($isLaunch->launchGallery as  $image) {
                                array_push($imagens, $image->show_link);
                            }
                        }
                        $property->imagens_lancamento = $imagens;
                    } else {
                        $property->show_route = Self::getPropertyShowURL($property, $property->finalidade_id);
                    }

                    $proximities = Self::getPropertyProximities($property);
                    $property->proximidades = array_slice($proximities, 0, 3);
                    $property->possui_mais_de_3_proximidades = count($proximities) > 3;

                    return $property;
                });
        });

        $userIsAuthAndIsSiteUser = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');
        $authUser = $userIsAuthAndIsSiteUser ? auth()->user() : null;

        return $data->map(function ($property) use ($userIsAuthAndIsSiteUser, $authUser) {
            $property->favorite_route_store = false;
            $property->favorite_route_destroy = false;
            $property->trash_route_store = false;
            $property->trash_route_destroy = false;
            $property->hasFavorited = false;

            if ($userIsAuthAndIsSiteUser) {
                $property->favorite_route_store = route('properties.favorites.store', $property->id);
                $property->favorite_route_destroy = route('properties.favorites.destroy', $property->id);
                $property->trash_route_store = route('properties.trashed.store', $property->id);
                $property->trash_route_destroy = route('properties.trashed.destroy', $property->id);
                $property->hasFavorited = Self::propertyIsFavoritedByUser($property, $authUser);
            }

            return $property;
        });
    }

    public static function getPropertyPriceMinAndMaxFilters($request)
    {
        $priceMin = $request->precomin ?? null;
        $priceMax = $request->precomax ?? null;

        // if (
        //     $request->has('price_range') &&
        //     $request->price_range &&
        //     strpos($request->price_range, '|') !== false
        // ) {
        //     $priceRange = explode('|', $request->price_range);

        //     $priceMin = $priceRange[0];
        //     $priceMax = $priceRange[1] === '>' ? null : $priceRange[1];
        // }

        return  [
            // 'pricemin' => str_replace(',', '.', str_replace('.', '', $priceMin)),
            // 'pricemax' => str_replace(',', '.', str_replace('.', '', $priceMax))
            'pricemin' => $priceMin,
            'pricemax' => $priceMax
        ];
    }

    public static function transformSiteSelectedPropertyData($property)
    {
        $property['valor_venda'] = formatMoney($property['valor_venda']);
        $property['valor_locacao'] = formatMoney($property['valor_locacao']);
        $property['valor_condominio'] = formatMoney($property['valor_condominio']);

        $property['proximidades'] = Self::getPropertyProximities($property);

        $property['youtube_video_id'] = Self::getPropertyYoutubeVideoId(
            $property['youtubeurl']
        );

        $property['publicado_em'] = Self::getPropertyPublicationDateDiffInDays(
            $property['updated_at']
        );

        $property['google_maps_iframe_src'] = Self::getPropertyGoogleMapsIframe(
            $property['endereco_map_lat'],
            $property['endereco_map_long']
        );

        $property['cidade_nome'] = $property->cidade()->first()->nome ?? 'NÃO INFORMADO';
        $property['bairro_nome'] = $property->bairro()->first()->nome ?? 'NÃO INFORMADO';
        $property['imovel_fotos'] = $property->imovelFotos()->select('arquivo')->get();

        return $property;
    }

    public static function selectedPropertyActivePriceTab($propertyFinalityId, $requestFinalityId = null)
    {
        if ($propertyFinalityId === 2) {
            return 'rent';
        }

        if ($propertyFinalityId === 1) {
            return 'buy';
        }

        if (!is_null($requestFinalityId) && $propertyFinalityId === 3) {
            if ((int) $requestFinalityId === 2) {
                return 'rent';
            }

            if ((int) $requestFinalityId === 1) {
                return 'buy';
            }
        }

        return 'buy';
    }

    public static function getFinalityByRouteName($currentRouteName)
    {
        $currentRouteNameParts = explode('.', $currentRouteName);

        return end($currentRouteNameParts);
    }

    public static function getPropertyListPageTitle($propertyTypeId, $finality, $location)
    {
        $typeId = $propertyTypeId ?? 'all';
        $locationSlug = !is_null($location) ? Str::slug($location) : 'all';
        $cacheKey = "page_title_type_{$typeId}_finality_{$finality}_loc_{$locationSlug}";

        $duration = now()->addHours(12);

        return Cache::remember($cacheKey, $duration, function () use ($propertyTypeId, $finality, $location) {
            $propertyTypeName = 'Imóveis';

            if (!is_null($propertyTypeId)) {
                $propertyTypeRegister = ($propertyTypeId == 15)
                    ? TipoImovel::find($propertyTypeId)
                    : CategoriaTipoImovel::find($propertyTypeId);

                if ($propertyTypeRegister) {
                    $propertyTypeName = ucfirst(strtolower($propertyTypeRegister->nome));
                }
            }

            $finalityName = $finality === 'buy' ? ' para comprar' : ' para alugar';
            $locationName = !is_null($location) ? ' em ' . $location : '';

            return $propertyTypeName . $finalityName . $locationName;
        });
    }

    public static function selectedPropertyPageTitle($property, $finality): string
    {
        $finalities = [
            'rent' => 'alugar',
            'buy' => 'comprar',
        ];

        $propertyType = (strripos($property->tipo_imovel_nome, 'COBERTURA') === false)
            ?
            ($property->categoria_tipo_imovel_nome === 'NÃO INFORMADO'
                ?   'Imóvel'
                :   $property->categoria_tipo_imovel_nome
            )
            :   str_replace("-", " ", $property->tipo_imovel_nome);

        $string = ucfirst(mb_strtolower($propertyType)) . ' para ';

        $string .= $finalities[$finality];

        $string .= ' em ' . $property['cidade_nome'] . ', ' . $property['bairro_nome'];

        return $string;
    }

    public static function selectedPropertyTitle($property): string
    {
        $title = "";

        if ($property['categoria_tipo_imovel_nome']) {
            (strripos($property->tipo_imovel_nome, 'COBERTURA') === false)
                ?   $title .= ucfirst(strtolower($property->categoria_tipo_imovel_nome))
                :   $title .= ucfirst(strtolower(str_replace("-", " ", $property->tipo_imovel_nome)));
        }

        if ($property['categoria_tipo_imovel_nome'] === 'TERRENO') {
            $title .= " de " . $property['area_terreno'] . "m²";
        } else {
            if ($property['area_util']) {
                $title .= " de " . $property['area_util'] . "m²";
            }
        }


        if ($property['dormitorios']) {
            $title .= " com " . $property['dormitorios'] . " quartos";
        }

        if ($property['bairro_nome']) {
            $title .= " em " . $property['bairro_nome'];
        }

        return $title;
    }

    public static function selectedPropertyAddress($property): string
    {
        $address = "";

        if ($property['endereco_logradouro']) {
            $address .= $property['endereco_logradouro'];
        }

        //if ($property['endereco_numero']) {
        //    $address .= ", " . $property['endereco_numero'];
        //}

        if ($property['bairro_nome']) {
            $address .= ", " . $property['bairro_nome'];
        }

        if ($property['cidade_nome']) {
            $address .= " - " . $property['cidade_nome'];
        }

        if ($property->cidade) {
            $address .= "/" . $property->cidade->estado->uf;
        }

        return $address;
    }

    public static function handlePropertyViewRegistration($propertyId, $ipAddress)
    {
        if (!Self::ipAddressHasRecentPropertyViewRegister($propertyId, $ipAddress)) {
            SiteImovelVisualizacao::create([
                'imovel_id' => $propertyId,
                'endereco_ip' => $ipAddress
            ]);
        }
    }

    public static function propertyIsInHighDemand($propertyRecentlyViewsCount)
    {
        return $propertyRecentlyViewsCount >= 50;
    }

    public static function propertyRecentlyViewsCount($propertyId)
    {
        return SiteImovelVisualizacao::query()
            ->where('imovel_id', $propertyId)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
    }

    public static function propertyViewsCount($propertyId)
    {
        return SiteImovelVisualizacao::query()
            ->where('imovel_id', $propertyId)
            ->count();
    }

    public static function propertyFavoritesCount($propertyId)
    {
        return SiteImovelFavorito::query()
            ->where('imovel_id', $propertyId)
            ->count();
    }

    public static function getPropertyTypes()
    {
        $cacheKey = 'property_types_options_with_totals';

        $duration = now()->addMinutes(60);

        return Cache::remember($cacheKey, $duration, function () use ($cacheKey) {

            // Log::info('CACHE MISS - Função: getPropertyTypes - Chave: ' . $cacheKey);

            $ids = [36, 15, 42, 40, 44, 4, 45, 9, 11, 13, 3, 43, 12];
            $cobertura = CategoriaTipoImovel::select('id', 'nome')->find(15);

            return CategoriaTipoImovel::select(DB::raw('count(*) as total, categorias_tipo_imovel.id,nome'))
                ->join('imoveis', 'categorias_tipo_imovel.id', '=', 'imoveis.categoria_tipo_imovel')
                ->where('imovel_status_id', '=', 4)
                ->whereIn('situacao_id', [51, 52])
                ->whereIn('categorias_tipo_imovel.id', $ids)
                ->whereNotNull('sitesync')
                ->groupby('categorias_tipo_imovel.id', 'nome')
                ->get()
                ->push($cobertura)
                ->sortBy(function ($categoria) use ($ids) {
                    return array_search($categoria->getKey(), $ids);
                });
        });
    }

    public static function getPropertyBroker(Imovel $property, $finalityId = null)
    {
        $midia = $property->imovelMidia()->where('tipo_midia_id', 29);

        if (isset($property->finalidade_id) && $property->finalidade_id !== 3) {
            $finalityId = $property->finalidade_id;
        }

        if (!is_null($finalityId) && in_array($finalityId, [1, 2])) {
            $midia = $midia->where('finalidade_id', $finalityId);
        }

        $midia = $midia->get();

        if (count($midia) === 0) {
            return false;
        }

        $broker = $midia->random(1)->first()->usuario;

        if (!$broker) {
            return false;
        }

        return $broker;
    }

    public static function getPropertyWhatsappNumber($broker, $agencyCrmId)
    {
        $whatsappNumber = '';

        if (
            $broker
            && $broker['creci'] !== ''
            && $broker['celular'] !== ''
        ) {
            $whatsappNumber = $broker['celular'];
        } else {
            $agency = Agency::where('agency_crm_id', $agencyCrmId)->first();

            if (!$agency || !$agency->whatsapp) {
                return [
                    'original' => '',
                    'formatted' => ''
                ];
            }

            $whatsappNumber = $agency->whatsapp_clean;
        }

        $whatsappNumberFormatted = strlen($whatsappNumber) === 11
            ? mask($whatsappNumber, '(##) #####-####')
            : mask($whatsappNumber, '(##) ####-####');

        return [
            'original' => $whatsappNumber,
            'formatted' => $whatsappNumberFormatted
        ];
    }

    public static function getUserPanelFavoritePropertiesWithLimit(User $user, int $limit)
    {
        return Self::getUserPanelFavoritePropertiesBaseQuery($user)
            ->limit($limit)
            ->get()
            ->map(function ($property) use ($user) {
                $property = Self::transformUserPanelPropertyData($property, $user);
                return $property;
            });
    }

    public static function getUserPanelFavoritePropertiesPaginated(User $user)
    {
        return Self::getUserPanelFavoritePropertiesBaseQuery($user)
            ->paginate(3)
            ->through(function ($property) use ($user) {
                $property = Self::transformUserPanelPropertyData($property, $user);
                return $property;
            });
    }

    public static function getUserPanelFolderFavoritePropertiesPaginated(User $user, SiteImovelFavoritoPasta $folder)
    {
        return Self::getUserPanelFavoritePropertiesBaseQuery($user)
            ->where('site_imovel_favorito_pasta_id', $folder->id)
            ->paginate(3)
            ->through(function ($property) use ($user) {
                $property = Self::transformUserPanelPropertyData($property, $user);
                return $property;
            });
    }

    public static function getUserPanelTrashedPropertiesPaginated(User $user)
    {
        return Self::getUserPanelTrashedPropertiesBaseQuery($user)
            ->paginate(3)
            ->through(function ($property) use ($user) {
                $property = Self::transformUserPanelPropertyData($property, $user);
                return $property;
            });
    }

    public static function getSimilarProperties(Imovel $property, $finalityId = null, $limit = 5)
    {
        $cacheKey = 'similar_properties_' . $property->id;

        $data = Cache::remember($cacheKey, 60, function () use ($property, $limit, $finalityId, $cacheKey) {

            // Log::info('CACHE MISS - Função: getSimilarProperties - Chave: ' . $cacheKey);

            $query = Self::sitePropertiesCarouselBaseQuery($finalityId)
                ->where('imoveis.id', '<>', $property->id)
                ->where('imoveis.tipo_imovel_id', $property->tipoImovel->id)
                ->where(function ($q) use ($property) {
                    if ($property->finalidade_id == 2) {
                        $q->where('finalidade_id', '=', 2);
                    } else {
                        $q->where('finalidade_id', '=', 1)
                            ->orWhere('finalidade_id', '=', 3);
                    }
                });

            $q = clone $query;
            if ($q->where('endereco_bairro_id', '=', $property->endereco_bairro_id)->count() > 0) {
                $query->where('endereco_bairro_id', '=', $property->endereco_bairro_id);
            }

            $tipo_coberturas = [35, 38, 39];
            if (in_array($property->tipoImovel->id, $tipo_coberturas)) {
                $query->whereIn('tipo_imovel_id', $tipo_coberturas);
            }

            return $query->limit($limit)->get();
        });

        $isAuthAndIsSiteUser = Self::isAuthAndIsSiteUser();

        return $data->map(function ($property) use ($finalityId, $isAuthAndIsSiteUser) {
            return Self::transformSiteCarouselPropertyData($property, $finalityId, $isAuthAndIsSiteUser);
        });
    }

    public static function getHighlightedProperties(Request $request, $limit = 10)
    {
        $cacheKey = 'highlighted_properties';

        if ($request->has('district_or_city_id')) {
            $cacheKey .= "_{$request->district_or_city_id}";
        }

        $data = Cache::remember($cacheKey, 60, function () use ($request, $limit, $cacheKey) {

            // Log::info('CACHE MISS - Função: getHighlightedProperties - Chave: ' . $cacheKey);

            $query = Self::sitePropertiesCarouselBaseQuery();

            if ($request->has('district_or_city_id')) {
                $districtOrCityId = $request->district_or_city_id;

                $districtOrCityIdExploded = explode('_', $districtOrCityId);

                $fieldValue = $districtOrCityIdExploded[1];

                $fieldName = 'imoveis.endereco_bairro_id';

                if ($districtOrCityIdExploded[0] === 'city') {
                    $fieldName = 'imoveis.endereco_cidade_id';
                }

                $query = $query->where($fieldName, $fieldValue);
            }

            $highlightedPropertiesQuery = clone $query;

            $highlightedProperties = $highlightedPropertiesQuery
                ->orderBy('imoveis.updated_at', 'DESC')
                ->where('destaque', 1)
                ->limit($limit)
                ->get();

            $highlightedPropertiesCount = count($highlightedProperties);

            if ($highlightedPropertiesCount < $limit) {
                $randomPropertiesQuery = clone $query;

                $randomProperties = $randomPropertiesQuery
                    ->orderBy(DB::raw('RAND()'))
                    ->limit($limit - $highlightedPropertiesCount)
                    ->get();

                $highlightedProperties = $highlightedProperties->merge($randomProperties);
            }

            return $highlightedProperties;
        });

        $isAuthAndIsSiteUser = Self::isAuthAndIsSiteUser();

        return $data->map(function ($property) use ($isAuthAndIsSiteUser) {
            return Self::transformSiteCarouselPropertyData($property, null, $isAuthAndIsSiteUser);
        });
    }

    public static function getPropertyTypeIdByFilter($filter)
    {
        $propertyTypes = [
            'apartamento' => 36,
            'business' => 47,
            'casa-terrea' => 42,
            'chácara' => 43,
            'comercial' => 11,
            'cond.-fechado' => 44,
            'conjunto-comercial' => 13,
            'flat' => 45,
            'fundo-de-comercio' => 46,
            'galpao' => 9,
            'loja' => 3,
            'outros' => 12,
            'sobrado' => 40,
            'terreno' => 4,
            'cobertura' => 15
        ];

        if (array_key_exists($filter, $propertyTypes)) {
            return $propertyTypes[$filter];
        }

        return null;
    }

    public static function getSelectedLocationsByFilter($filter): array
    {
        $cacheKey = 'locations_by_filter_' . md5($filter);

        $duration = now()->addHours(24);

        return Cache::remember($cacheKey, $duration, function () use ($filter, $cacheKey) {

            // Log::info('CACHE MISS - Função: getSelectedLocationsByFilter - Chave: ' . $cacheKey);

            $selectedLocations = [];
            $locations = explode(',', $filter);

            foreach ($locations as $location) {
                $locationParts = explode('>', $location);
                $city = $locationParts[0] ?? null;
                $district = $locationParts[1] ?? null;

                if (is_null($city)) continue;

                $cityFormatted = str_replace('_', ' ', $city);
                $cityRegister = Cidade::where('estado_id', 25)->where('nome', $cityFormatted)->first();

                if (!$cityRegister) continue;

                if (!$district) {
                    $selectedLocations[] = [
                        'value' => $cityRegister->id,
                        'label' => $cityRegister->nome,
                        'cidade_slug' => $city,
                        'type' => 'city'
                    ];
                } else {
                    $districtFormatted = str_replace('_', ' ', $district);
                    $districtRegister = Bairro::query()
                        ->where('cidade_id', $cityRegister->id)
                        ->where('nome', $districtFormatted)
                        ->first();

                    if ($districtRegister) {
                        $selectedLocations[] = [
                            'value' => $districtRegister->id,
                            'label' => "{$districtRegister->nome}, {$cityRegister->nome}",
                            'cidade_nome' => $cityRegister->nome,
                            'cidade_slug' => $city,
                            'bairro_slug' => $district,
                            'type' => 'district'
                        ];
                    }
                }
            }

            return $selectedLocations;
        });
    }

    public static function getPropertySlugInfo(Imovel $property)
    {
        $propertyType = (strripos($property->tipo_imovel_nome, 'COBERTURA') === false) ? $property->categoria_tipo_imovel_nome : $property->tipo_imovel_nome;

        $slugInfoParts[] = $propertyType;

        if ($property->finalidade_id === 1) {
            $slugInfoParts[] = 'para-comprar';
        }

        if ($property->finalidade_id === 2) {
            $slugInfoParts[] = 'para-alugar';
        }

        if ($property->finalidade_id === 3) {
            $slugInfoParts[] = 'para-comprar-ou-alugar';
        }

        if ($property->bairro) {
            $slugInfoParts[] = $property->bairro->nome;
        }

        if ($property->cidade) {
            $slugInfoParts[] = $property->cidade->nome . '-' . $property->cidade->uf;
        }

        return implode('-', $slugInfoParts);
    }

    public static function removePropertiesOfFolder(User $user, SiteImovelFavoritoPasta $siteImovelFavoritoPasta)
    {
        SiteImovelFavorito::where([
            'site_user_id' => $user->id,
            'site_imovel_favorito_pasta_id' => $siteImovelFavoritoPasta->id
        ])->delete();
    }

    public static function getUserFolders(User $user)
    {
        return SiteImovelFavoritoPasta::query()
            ->withCount('imovelFavoritos')
            ->where('site_user_id', $user->id)
            ->get();
    }

    public static function folderBelongsToUser(SiteImovelFavoritoPasta $folder, User $user)
    {
        return $folder->site_user_id === $user->id;
    }

    private static function transformUserPanelPropertyData(Imovel $property, User $user)
    {
        $property->valor_venda_ou_locacao = Self::getPropertyPrice(
            $property->valor_venda,
            $property->valor_locacao,
            $property->finalidade_id
        );

        $launch = Launch::where('property_crm_id', $property->id)->where('status', 1)->first();
        if ($launch) {
            $property->show_route = Self::getPropertyLaunchShowURL($property);
            $imagens = [];
            if ($launch->launchGallery) {
                foreach ($launch->launchGallery as $image) {
                    array_push($imagens, $image->show_link);
                }
            }
            $property->imagens_lancamento = $imagens;
        } else {
            $property->show_route = Self::getPropertyShowURL($property);
        }

        $property->favorite_route_destroy = route('properties.favorites.destroy', $property->id);
        $property->trash_route_store = route('properties.trashed.store', $property->id);
        $property->trash_route_destroy = route('properties.trashed.destroy', $property->id);
        $property->add_to_folder_route = route('user.properties.add-to-favorite-folder', $property->id);
        $property->hasTrashed = Self::propertyIsTrashedByUser($property, $user);
        $property->cidade_nome = $property->cidade()->first()->nome ?? 'NÃO INFORMADO';
        $property->bairro_nome = $property->bairro()->first()->nome ?? 'NÃO INFORMADO';

        $proximities = Self::getPropertyProximities($property);

        $property->proximidades = array_slice($proximities, 0, 3);
        $property->possui_mais_de_3_proximidades = count($proximities) > 3;

        return $property;
    }

    public static function transformSiteCarouselPropertyData(
        Imovel $property,
        $finalityId = null,
        $isAuthAndIsSiteUser = false
    ) {
        $property->valor_venda_ou_locacao = Self::getPropertyPriceBasedOnFinalityFilter(
            $property,
            $finalityId ?? 1
        );

        $launch = Launch::where('property_crm_id', $property->id)->where('status', 1)->first();
        if ($launch) {
            $property->show_route = Self::getPropertyLaunchShowURL($property);
            // $property->imagens_lancamento = $isLaunch->launchGallery;
            $imagens = [];
            if ($launch->launchGallery) {
                foreach ($launch->launchGallery as  $image) {
                    array_push($imagens, $image->show_link);
                }
            }
            $property->imagens_lancamento = $imagens;
            $property->nome_empreendimento = $launch->name;
        } else {
            $property->show_route = Self::getPropertyShowURL($property, $finalityId);
        }

        $property->favorite_route_store = false;
        $property->favorite_route_destroy = false;
        $property->trash_route_store = false;
        $property->hasFavorited = false;

        if ($isAuthAndIsSiteUser) {
            $property->favorite_route_store = route('properties.favorites.store', $property->id);
            $property->favorite_route_destroy = route('properties.favorites.destroy', $property->id);
            $property->trash_route_store = route('properties.trashed.store', $property->id);
            $property->hasFavorited = Self::propertyIsFavoritedByUser($property, auth()->user());
        }

        $proximities = Self::getPropertyProximities($property);
        $property->proximidades = array_slice($proximities, 0, 3);
        $property->possui_mais_de_3_proximidades = count($proximities) > 3;

        return $property;
    }

    private static function getPropertyShowURL($property, $finalityId = null)
    {
        $showLink = $property->show_link;

        if (!is_null($finalityId)) {
            $showLink = $showLink . '?finalidade_id=' . $finalityId;
        }

        return $showLink;
    }

    private static function userPanelPropertiesBaseQuery()
    {
        return Imovel::with(
            'imovelFotos:imovel_id,arquivo',
            'cidade:id,nome',
            'bairro:id,nome',
            'categoriaTipoImovel:id,nome'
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
                'valor_condominio',
                'valor_iptu',
                'descricao_completa',
                'imoveis.created_at',
                'imoveis.updated_at',
                'categoria_tipo_imovel',
                'tipo_imovel_id',
                'imoveis.finalidade_id',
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
            );
    }

    private static function getUserPanelFavoritePropertiesBaseQuery(User $user)
    {
        return Self::userPanelPropertiesBaseQuery()
            ->join('site_imovel_favoritos', 'site_imovel_favoritos.imovel_id', 'imoveis.id')
            ->where('site_imovel_favoritos.site_user_id', $user->id)
            ->addSelect('site_imovel_favoritos.site_imovel_favorito_pasta_id')
            ->orderBy('site_imovel_favoritos.created_at', 'DESC');
    }

    private static function getUserPanelTrashedPropertiesBaseQuery(User $user)
    {
        return Self::userPanelPropertiesBaseQuery()
            ->join('site_imovel_descartados', 'site_imovel_descartados.imovel_id', 'imoveis.id')
            ->where('site_imovel_descartados.site_user_id', $user->id)
            ->orderBy('site_imovel_descartados.created_at', 'DESC');
    }

    /* private static function getPropertyYoutubeVideoId($youtubeUrl)
    {
        if (!$youtubeUrl) {
            return null;
        }

        $youtubeVideoId = null;

        if (strpos($youtubeUrl, '?v=') !== false) {
            $youtubeVideoId = explode('?v=', $youtubeUrl)[1];
        } else if (strpos($youtubeUrl, 'be/') !== false) {
            $youtubeVideoId = explode('be/', $youtubeUrl)[1];
        }

        if ($youtubeVideoId && strpos($youtubeVideoId, '&') !== false) {
            $youtubeVideoId = explode('&', $youtubeVideoId)[0];
        }

        return $youtubeVideoId;
    } */

    private static function getPropertyYoutubeVideoId(?string $youtubeUrl): ?string
    {
        if (!$youtubeUrl) {
            return null;
        }

        // 1) Se já vier só o ID (11 caracteres alfanuméricos, “–” ou “_”), retorna direto
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $youtubeUrl)) {
            return $youtubeUrl;
        }

        // 2) Tenta extrair de qualquer URL do YouTube
        $pattern = '%(?:youtu(?:\.be/|be\.com/(?:watch\?(?:.*&)?v=|embed/|v/)))' .
            '([A-Za-z0-9_-]{11})%x';

        if (preg_match($pattern, $youtubeUrl, $matches)) {
            return $matches[1];
        }

        // não encontrou nada
        return null;
    }

    private static function getPropertyPublicationDateDiffInDays($propertyUpdatedAt)
    {
        $propertyUpdatedAt = Carbon::parse($propertyUpdatedAt);

        if ($propertyUpdatedAt->isYesterday()) {
            return 'ontem';
        }

        if ($propertyUpdatedAt->isToday()) {
            return 'hoje';
        }

        $publicationDateDiffInDays = $propertyUpdatedAt->diffInDays(now());

        return "há {$publicationDateDiffInDays} dias";
    }

    private static function getPropertyGoogleMapsIframe($lat, $long)
    {
        if ($lat && $long) {
            return 'https://maps.google.com/maps?q=' . $lat . ',' . $long . '&;z=14&output=embed';
        }

        return null;
    }

    private static function ipAddressHasRecentPropertyViewRegister($propertyId, $ipAddress)
    {
        return SiteImovelVisualizacao::query()
            ->where('imovel_id', $propertyId)
            ->where('endereco_ip', $ipAddress)
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();
    }

    public static function getPropertyPriceBasedOnFinalityFilter($propertyData, $finalityId)
    {
        $propertyPrice = $propertyData['valor_locacao'];

        if ($propertyData['finalidade_id'] == 1) {
            $propertyPrice = $propertyData['valor_venda'];
        } else if ($propertyData['finalidade_id'] == 3) {
            if ($finalityId == 1) {
                $propertyPrice = $propertyData['valor_venda'];
            } else if ($finalityId == 2) {
                $propertyPrice = $propertyData['valor_locacao'];
            }
        }

        return formatMoney($propertyPrice, 2, ',', '.');
    }

    public static function getPropertyPrice($buyPrice, $rentPrice, $finalityId)
    {
        if ($finalityId == 2) {
            $propertyPrice = $rentPrice;
        } else {
            $propertyPrice = $buyPrice;
        }

        return formatMoney($propertyPrice, 2, ',', '.');
    }

    public static function getPropertyProximities($propertyData)
    {
        $proximities = [];

        if ($propertyData['NOME_METRO_1']) {
            $proximities[] = 'Metrô';
        }

        if ($propertyData['NOME_ESCOLA_1']) {
            $proximities[] = 'Escola';
        }

        if ($propertyData['NOME_ONIBUS_1']) {
            $proximities[] = 'Ônibus';
        }

        if ($propertyData['SHOPPING_NOME1']) {
            $proximities[] = 'Shopping';
        }

        if ($propertyData['NOME_CICLO_1']) {
            $proximities[] = 'Ciclovia';
        }

        if ($propertyData['NOME_HOSPITAL_1']) {
            $proximities[] = 'Hospital';
        }

        if ($propertyData['FEIRA_NOME_1']) {
            $proximities[] = 'Feira';
        }

        if ($propertyData['PARQUE_1']) {
            $proximities[] = 'Parque';
        }

        if ($propertyData['NOME_CLUBE_1']) {
            $proximities[] = 'Clube';
        }

        return $proximities;
    }

    public static function tableFilter(Request $request)
    {
        $properties = Imovel::disponivelNoSite()->with(
            'cidade:id,nome',
            'bairro:id,nome',
            'categoriaTipoImovel:id,nome',
            'agencia:id,nome'
        );

        if ($request->has('propertyCitySelect') && $request->propertyCitySelect !== null) {
            $properties->where('endereco_cidade_id', $request->propertyCitySelect);
        }

        if ($request->has('propertyForSelect') && $request->propertyForSelect !== null) {
            $finalidade = $request->propertyForSelect;

            if ($finalidade == 4) {
                // Quando o valor do select for "Permuta", busca por ACEITA_PERMUTA = 1
                $properties->where('ACEITA_PERMUTA', 1);
            } elseif ($finalidade != 3) {
                // Evita aplicar filtro se for "Todos"
                $properties->where('finalidade_id', $finalidade);
            }
        }

        if ($request->has('propertyTypeSelect') && $request->propertyTypeSelect !== null) {
            // $properties->where('categoria_tipo_imovel', $request->propertyTypeSelect);
            $types = TipoImovel::select('id')->where('categoria_tipo_imovel_id', $request->propertyTypeSelect)->get();
            $properties->whereIn('tipo_imovel_id', $types);
        }

        if ($request->has('propertySearchInput') && $request->propertySearchInput !== null) {
            $propertySearchInput = $request->propertySearchInput;

            $properties->where(function (Builder $query) use ($propertySearchInput) {
                $query
                    ->whereHas('bairro', function (Builder $query) use ($propertySearchInput) {
                        $query->where('nome', 'like', "%$propertySearchInput%");
                    })
                    ->orWhereHas('categoriaTipoImovel', function (Builder $query) use ($propertySearchInput) {
                        $query->where('nome', 'like', "%$propertySearchInput%");
                    })
                    ->orWhereHas('cidade', function (Builder $query) use ($propertySearchInput) {
                        $query->where('nome', 'like', "%$propertySearchInput%");
                    })
                    ->orWhereHas('agencia', function (Builder $query) use ($propertySearchInput) {
                        $query->where('nome', 'like', "%$propertySearchInput%");
                    })
                    ->orWhere('proprietario_nome', 'like', "%$propertySearchInput%")
                    ->orWhere('imoveis.id', 'like', "%$propertySearchInput%");
            });
        }

        return $properties;
    }

    public static function propertyIsFavoritedByUser(Imovel $imovel, User $user)
    {
        return SiteImovelFavorito::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => $user->id
        ])->exists();
    }

    private static function propertyIsTrashedByUser(Imovel $imovel, User $user)
    {
        return SiteImovelDescartado::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => $user->id
        ])->exists();
    }

    public static function isAuthAndIsSiteUser()
    {
        return auth()->check() && UserService::userRoleIs(auth()->user(), 'site');
    }

    private static function sitePropertiesCarouselBaseQuery($finalityId = null)
    {
        return Imovel::disponivelNoSite($finalityId)
            ->semDescartados()
            ->with(
                'imovelFotos:imovel_id,arquivo',
                'cidade:id,nome',
                'bairro:id,nome',
                'categoriaTipoImovel:id,nome'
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
                'valor_promo',
                'categoria_tipo_imovel',
                'tipo_imovel_id',
                'imoveis.finalidade_id',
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
            );
    }

    public static function getPropertyLaunchShowURL($property)
    {
        $slugInfo = Self::getPropertySlugInfo($property);
        return trim(route('site.launch.show', Slug::slugify($slugInfo) . '-' . $property->id), '-');
    }

    public static function getPropertyComercialType(Imovel $imovel)
    {
        $type_category = $imovel->tipoImovel->categoriaTipoImovel;

        $types_comercial = [3, 9, 11, 13];
        $not_comercial_type = 0;
        $is_comercial_type = 0;

        if (in_array($type_category->id, $types_comercial)) {
            $is_comercial_type = 1;
        } else {
            $not_comercial_type = 1;
        }

        if ($not_comercial_type == 0 && $is_comercial_type == 1) {
            return true;
        }

        return false;
    }

    public static function shouldDisplayTotalArea(Imovel $imovel)
    {
        $type_category = $imovel->tipoImovel->categoriaTipoImovel;
        $types_selected = [23, 24, 34, 37, 38, 40, 42, 49]; //40, 42

        if (in_array($type_category->id, $types_selected)) {
            return true;
        }
        return false;
    }

    public static function updatePropertyUserOld($property)
    {
        if (!$property)
            return false;

        $year = Carbon::createFromFormat('Y-m-d H:i:s', $property->created_at)->year;
        $maxComparePorperty = Carbon::now()->subDays(180);
        if ($year == 2021 && $property->updated_at->lte($maxComparePorperty)) {
            $agencies = [
                ["agency_id" => 1, "user_id" => 10861], //Sala Vip Santana
                ["agency_id" => 2, "user_id" => 10862], //Sala Vip Cantareira
                ["agency_id" => 5, "user_id" => 10863], //Sala Vip Sao Bento
                ["agency_id" => 3, "user_id" => 10865], //Sala Vip Serra
                ["agency_id" => 12, "user_id" => 10864] //Sala Vip Guarulhos
            ];
            foreach ($agencies as $a) {
                if ($a['agency_id'] == $property->agencia_id) {
                    $userId = $a["user_id"];
                    break;
                }
            }
            if (isset($userId)) {
                $userExists = $property->imovelMidia()->where([['tipo_midia_id', 29], ['usuario_id', '=', $userId]])->first();
                if (!isset($userExists)) {
                    $removeMidia = $property->imovelMidia()->where([['tipo_midia_id', 29], ['usuario_id', '<>', $userId]])->delete();
                    if ($removeMidia) {
                        $property->imovelMidia()->create(["finalidade_id" => $property->finalidade_id, "usuario_id" => $userId, "tipo_midia_id" => 29]);
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        } elseif ($year == 2021) {
            return true;
        } else {
            return false;
        }
    }
}
