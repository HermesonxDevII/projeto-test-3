<?php

namespace App\Services;

// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
// use Carbon\Carbon;
use App\Models\{Launch, LaunchGallery, Plants, PlantGallery};
use App\Models\CRM\{
    Imovel,
    SiteImovelVisualizacao,
};
// use App\Models\User;
 use Illuminate\Support\Facades\Cache;
use App\Services\PropertyService;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Slug;

class LaunchService
{
    public static function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $launch = new Launch;
            $launch->property_crm_id = $request->launch['property_crm_id'];
            $launch->title = $request->launch['title'];
            $launch->name = $request->launch['name'];
            $launch->plant_description = ($request->launch['plant_description']) ? $request->launch['plant_description'] : null;
            (isset($request->launch['status'])) ? $launch->status = 1 : $launch->status = 0;

            if ($request->hasFile('launch.top_image') && $request->file('launch.top_image')->isValid()) {
                // $nameFile = $request->launch['top_image']->getClientOriginalName();
                $nameFile = 'imovel_' . $launch->property_crm_id . '_topo.' . $request->launch['top_image']->extension();
                $launch->top_image = $request->launch['top_image']->storeAs("public/launch/imovel_$launch->property_crm_id", $nameFile);
            }
            $launch->save();

            if (isset($request->launch['images'])) {
                foreach ($request->launch['images'] as $key => $imagem) {
                    if ($request->hasFile('launch.images.' . $key) && $request->file('launch.images.' . $key)->isValid()) {
                        $launchGallery = new LaunchGallery;
                        $launchGallery->launch_id = $launch->id;
                        // $nameFile = $imagem->getClientOriginalName();
                        $nameFile = 'imovel_' . $launch->property_crm_id . '_' . date('HisYmd') . '.' . $key . '.' . $imagem->extension();
                        $launchGallery->image = $imagem->storeAs("public/launch/imovel_$launch->property_crm_id/galeria", $nameFile);
                        $launchGallery->save();
                    }
                }
            }

            if (isset($request->launch['plant'])) {
                foreach ($request->launch['plant'] as $key => $plant) {
                    $plants = new Plants;
                    $plants->launch_id = $launch->id;
                    $plants->title = $plant['title'];
                    $plants->save();

                    foreach ($plant as $keyImg => $imagem) {
                        if (is_array($imagem) && $request->hasFile('launch.plant.' . $key . '.' . $keyImg . '.images') && $request->file('launch.plant.' . $key . '.' . $keyImg . '.images')->isValid()) {
                            // $nameFile = $imagem['images']->getClientOriginalName();
                            $nameFile = 'imovel_' . $launch->property_crm_id . '_' . date('HisYmd') . '.' . $key . '.' . $keyImg . '.' . $imagem['images']->extension();
                            $plantGallery = new PlantGallery;
                            $plantGallery->plant_id = $plants->id;
                            $plantGallery->subtitle = $imagem['legenda'];
                            $plantGallery->image = $imagem['images']->storeAs("public/launch/imovel_$launch->property_crm_id/plantas", $nameFile);
                            $plantGallery->save();
                        }
                    }
                }
            }

            DB::commit();
            return $launch;
        } catch (\Throwable $th) {
            DB::rollback();

            echo $th;
            exit();
        }
    }

    public static function tableFilter(Request $request)
    {

        $launchs = Launch::with('imovel:id,endereco_bairro_id,endereco_cidade_id,agencia_id,proprietario_nome,tipo_imovel_id')->get();
        foreach ($launchs as $launch) {
            $launch->imovel->cidade->nome;
            $launch->imovel->bairro->nome;
            $launch->imovel->agencia->nome;
            $launch->imovel->tipoImovel->categoriaTipoImovel->nome;
            $launch->show_route = PropertyService::getPropertyLaunchShowURL($launch->imovel);
        }

        if ($request->has('propertySearchInput') && $request->propertySearchInput !== null) {
            $searchInput = $request->propertySearchInput;

            $launchs->where(function (Builder $query) use ($searchInput) {
                $query->whereHas('bairro', function (Builder $query) use ($searchInput) {
                    $query->where('nome', 'like', "%$searchInput%");
                })
                    ->orWhereHas('categoriaTipoImovel', function (Builder $query) use ($searchInput) {
                        $query->where('nome', 'like', "%$searchInput%");
                    })
                    ->orWhereHas('cidade', function (Builder $query) use ($searchInput) {
                        $query->where('nome', 'like', "%$searchInput%");
                    })
                    ->orWhereHas('agencia', function (Builder $query) use ($searchInput) {
                        $query->where('nome', 'like', "%$searchInput%");
                    })
                    ->orWhere('proprietario_nome', 'like', "%$searchInput%")
                    ->orWhere('id', 'like', "%$searchInput%");
            });
        }

        return $launchs;
    }

    public static function selectedLaunchPageTitle($property): string
    {

        $propertyType = $property['categoria_tipo_imovel_nome'] === 'NÃO INFORMADO'
            ? 'Imóvel'
            :  $property['categoria_tipo_imovel_nome'];

        $string = ucfirst(mb_strtolower($propertyType));

        $string .= ' em ' . $property['cidade_nome'] . ', ' . $property['bairro_nome'];

        return $string;
    }

    public static function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $launch = Launch::findOrFail($id);
            //  $launch->fill($request->launch);
            $launch->property_crm_id = $request->launch['property_crm_id'];
            $launch->title = $request->launch['title'];
            $launch->name = $request->launch['name'];
            $launch->plant_description = ($request->launch['plant_description']) ? $request->launch['plant_description'] : null;
            (isset($request->launch['status'])) ? $launch->status = 1 : $launch->status = 0;

            if ($request->hasFile('launch.top_image') && $request->file('launch.top_image')->isValid()) {
                $nameFile = 'imovel_' . $launch->property_crm_id . '_topo.' . $request->launch['top_image']->extension();
                $launch->top_image = $request->launch['top_image']->storeAs("public/launch/imovel_$launch->property_crm_id", $nameFile);
            }
            $launch->save();

            //deletar imagens galeria
            $launchGallerysIds = [];
            if (isset($request->launch['images-read'])) {
                foreach ($request->launch['images-read'] as $launchGallery) {
                    $launchGalleryCreatedOrUpdated = $launch->launchGallery()->updateOrCreate([
                        'id' => $launchGallery['id']
                    ], $launchGallery);
                    array_push($launchGallerysIds, $launchGalleryCreatedOrUpdated->id);
                }
            }
            foreach ($launch->launchGallery()->whereNotIn('id', $launchGallerysIds)->get() as $img) {
                $launch->launchGallery()->whereNotIn('id', $launchGallerysIds)->delete();
            }


            //cadastrar novas imagens galeria
            if (isset($request->launch['images'])) {
                foreach ($request->launch['images'] as $key => $imagem) {
                    if ($request->hasFile('launch.images.' . $key) && $request->file('launch.images.' . $key)->isValid()) {
                        $launchGallery = new LaunchGallery;
                        $launchGallery->launch_id = $launch->id;
                        $nameFile = 'imovel_' . $launch->property_crm_id . '_' . date('HisYmd') . '.' . $key . '.' . $imagem->extension();
                        $launchGallery->image = $imagem->storeAs("public/launch/imovel_$launch->property_crm_id/galeria", $nameFile);
                        $launchGallery->save();
                        sleep(1);
                    }
                }
            }

            //apaga item(s) de plantas
            $plantsId = array();
            if (isset($request->launch['plant'])) {
                foreach ($request->launch['plant'] as $plant) {
                    if (isset($plant['id']) && in_array($plant['id'], $launch->plants()->pluck('id')->toArray())) {
                        array_push($plantsId, $plant['id']);
                    }

                    //apaga item imagem da galeria de plantas
                    $plant_ids = (isset($plant['id'])) ? Plants::find($plant['id'])->plantGallery()->pluck('id')->toArray() : [];
                    $imagensId = array();
                    foreach ($plant as $keyImg => $imagem) {
                        if (is_array($imagem) && isset($imagem['id']) && in_array($imagem['id'], $plant_ids)) {
                            array_push($imagensId, $imagem['id']);
                        }
                    }
                    if (isset($plant['id'])) {
                        Plants::find($plant['id'])->plantGallery()->whereNotIn('id', $imagensId)->delete();
                    }
                }
            }

            foreach ($launch->plants()->whereNotIn('id', $plantsId)->get() as $plant) {
                // foreach($plant->plantGallery()->get() as $img){
                //     unlink(imageView($img->image));
                // }
                $plant->plantGallery()->delete();
            }
            $launch->plants()->whereNotIn('id', $plantsId)->delete();

            //cadastrar nova galeria de plantas
            if (isset($request->launch['plant'])) {
                foreach ($request->launch['plant'] as $key => $plant) {

                    if (!isset($plant['id'])) {
                        $plants = new Plants;
                        $plants->launch_id = $launch->id;
                        $plants->title = $plant['title'];
                        $plants->save();
                    } else {
                        $plants = Plants::find($plant['id']);
                        $plants->fill($plant)->update();
                    }

                    //cadastrar item imagens da galeria de planta
                    foreach ($plant as $keyImg => $imagem) {
                        if (isset($imagem['images']) && $request->hasFile('launch.plant.' . $key . '.' . $keyImg . '.images') && $request->file('launch.plant.' . $key . '.' . $keyImg . '.images')->isValid()) {
                            sleep(1);
                            $nameFile = 'imovel_' . $launch->property_crm_id . '_' . date('HisYmd') . '.' . $key . '.' . $keyImg . '.' . $imagem['images']->extension();
                            $plantGallery = new PlantGallery;
                            $plantGallery->plant_id = $plants->id;
                            $plantGallery->subtitle = $imagem['legenda'];
                            $plantGallery->image = $imagem['images']->storeAs("public/launch/imovel_$launch->property_crm_id/plantas", $nameFile);
                            $plantGallery->save();
                        } else if (is_array($imagem) && isset($imagem['id'])) {
                            $plantGallery = PlantGallery::find($imagem['id']);
                            $plantGallery->subtitle = $imagem['legenda'];
                            $plantGallery->update();
                        }
                    }
                }
            }

            DB::commit();
            return $launch;
        } catch (\Throwable $th) {
            DB::rollback();

            echo $th;
            exit();
        }
    }

    public static function getAnotherLaunchs(Imovel $property)
    {
        $data = Launch::where('property_crm_id', '<>', $property->id)
            ->where('status', 1)
            ->with('imovel:id,endereco_bairro_id,endereco_cidade_id,dormitorios,wc,salas,vagas,area_util,valor_venda,valor_locacao,categoria_tipo_imovel,tipo_imovel_id,imoveis.finalidade_id,tourvirtual,NOME_METRO_1,NOME_ESCOLA_1,NOME_ONIBUS_1,SHOPPING_NOME1,NOME_CICLO_1,NOME_HOSPITAL_1,FEIRA_NOME_1,PARQUE_1,NOME_CLUBE_1')
            ->limit(5)
            ->orderBy('id', 'desc')
            ->get();
        foreach ($data as $launch) {
            $launch->imovel->disponivelNoSite(1)->semDescartados()
                ->with(
                    'cidade:id,nome',
                    'bairro:id,nome',
                    'categoriaTipoImovel:id,nome'
                );
            $launch->imovel->imovelFotos;
        }

        $isAuthAndIsSiteUser = PropertyService::isAuthAndIsSiteUser();

        return $data->map(function ($property) use ($isAuthAndIsSiteUser) {
            return PropertyService::transformSiteCarouselPropertyData($property->imovel, 1, $isAuthAndIsSiteUser);
        });
    }

    public static function getHighlightedLaunchs(Request $request)
    {
        $cacheKey = http_build_query($request->except('_', 'limit'));
        $finalityId = 1;
        $perPage = 20;
        $currentPage = $request->input('page', 1);
        
        $data = Cache::remember($cacheKey, 5, function () use ($request, $finalityId, $perPage, $currentPage) {

            $query = Launch::where('status', 1)
                ->whereNull('deleted_at')
                ->with([
                    'imovel' => function ($q) use ($finalityId) {
                        $q->disponivelNoSite($finalityId)
                        ->semDescartados()
                        ->with([
                            'imovelFotos:imovel_id,arquivo',
                            'atributos:nome',
                            'cidade:id,nome,uf',
                            'bairro:id,nome',
                        ])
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
                },
                'launchGallery'
                ])
                ->orderBy('updated_at', 'desc');

                   $validProperties = collect();
        $offset = 0;
        $batchSize = 50;
        $skipped = ($currentPage - 1) * $perPage;

        while ($validProperties->count() < ($perPage + $skipped)) {
            $launches = (clone $query)
                ->offset($offset)
                ->limit($batchSize)
                ->get();

            if ($launches->isEmpty()) break;

            foreach ($launches as $launch) {
                $property = $launch->imovel;

                if (!$property) continue;

                $property->valor_venda_ou_locacao = PropertyService::getPropertyPriceBasedOnFinalityFilter($property, $finalityId);
                $property->proximities = PropertyService::getPropertyProximities($property);
                $property->show_route = PropertyService::getPropertyLaunchShowURL($property);
                $property->imagens_lancamento = collect(optional($property->launchGallery)->pluck('show_link'))->toArray();
                $property->imovel_fotos = optional(
                    $property->imovelFotos()->select('arquivo')->get()
                )->toArray() ?? [];

                $proximities = PropertyService::getPropertyProximities($property);
                $property->proximidades = array_slice($proximities, 0, 3);
                $property->possui_mais_de_3_proximidades = count($proximities) > 3;

                $validProperties->push($property);
            }

            $offset += $batchSize;
        }

        $finalPageItems = $validProperties->slice($skipped, $perPage)->values();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $finalPageItems,
            $validProperties->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $paginator;
    });

    // Transforma favoritos e rotas
    $userIsAuthAndIsSiteUser = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');
    $authUser = $userIsAuthAndIsSiteUser ? auth()->user() : null;

    $data->getCollection()->transform(function ($property) use ($userIsAuthAndIsSiteUser, $authUser) {
        $property->favorite_route_store = $property->favorite_route_destroy = false;
        $property->trash_route_store = $property->trash_route_destroy = false;
        $property->hasFavorited = false;

        if ($userIsAuthAndIsSiteUser) {
            $property->favorite_route_store = route('properties.favorites.store', $property->id);
            $property->favorite_route_destroy = route('properties.favorites.destroy', $property->id);
            $property->trash_route_store = route('properties.trashed.store', $property->id);
            $property->trash_route_destroy = route('properties.trashed.destroy', $property->id);
            $property->hasFavorited = PropertyService::propertyIsFavoritedByUser($property, $authUser);
        }

        return $property;
    });

    return $data;
    }

    public static function getMostSeen($city)
    {

        $visualizacoesMax = SiteImovelVisualizacao::select('imovel_id',  DB::raw('count(*) as total'))
            ->join('imoveis', function ($join) use ($city) {
                $join->on('imoveis.id', '=', 'site_imovel_visualizacoes.imovel_id')
                    ->where('imoveis.endereco_cidade_id', '=', $city);
            })
            ->orderByDesc('total')
            ->groupBy('imovel_id')
            ->limit(4);

        $data = Imovel::select('id', 'endereco_bairro_id', 'endereco_cidade_id')
            ->joinSub($visualizacoesMax, 'site_imovel_visualizacoes', function ($join) {
                $join->on('imoveis.id', '=', 'site_imovel_visualizacoes.imovel_id');
            })->with('cidade:id,nome', 'bairro:id,nome')->get();

        foreach ($data as $imovel) {
            // $imovel->teste = self::setFormatString($imovel->cidade->nome);
            $imovel->route = route('site.properties.index.buy', [
                'propertyType' => 'todos',
                'city' => self::setFormatString($imovel->cidade->nome),
                'district' => self::setFormatString($imovel->bairro->nome)
            ]);
        }

        return $data;
    }

    private static function setFormatString($string)
    {
        $newString = mb_strtolower($string, 'UTF-8');
        $newString = str_replace(' ', '_', $newString);
        $newString = str_replace('.', '', $newString);
        $newString = str_replace('-', '', $newString);
        $newString = str_replace('ã', 'a', $newString);
        return $newString;
    }
}
