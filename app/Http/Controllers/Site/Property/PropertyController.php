<?php

namespace App\Http\Controllers\Site\Property;

use App\Traits\Slug;
use App\Models\CRM\Imovel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Services\{PropertyService, FeatureService, UserService};

class PropertyController extends Controller
{
    // public function index($propertyType = null, $city = null, $district = null, Request $request)
    public function index(Request $request)
    {
        $propertyType = $request->input('propertyType');
        $city = $request->input('city');
        $district = $request->input('district');

        $priceMinAndMax = PropertyService::getPropertyPriceMinAndMaxFilters($request);

        $propertyTypeId = null;

        if (!is_null($propertyType)) {
            $propertyTypeId = PropertyService::getPropertyTypeIdByFilter($propertyType);
            $request->request->add([
                'tipo_imovel_id' => $propertyTypeId
            ]);
        }

        $propertyTypes = collect([]);

        if ($request->has('tipo_imovel_id')) {
            $propertyTypes = Str::of($request->tipo_imovel_id)->explode(',');
        }

        $selectedLocations = [];

        if ($request->has('onde')) {
            $selectedLocations = PropertyService::getSelectedLocationsByFilter($request->onde);
        }

        if (!$request->has('onde') && !is_null($city) && is_null($district)) {
            $request->request->add([
                'onde' => $city
            ]);
            $selectedLocations = PropertyService::getSelectedLocationsByFilter($request->onde);
        }

        if (!$request->has('onde') && !is_null($city) && !is_null($district)) {
            $request->request->add([
                'onde' => "{$city}>{$district}"
            ]);
            $selectedLocations = PropertyService::getSelectedLocationsByFilter($request->onde);
        }

        $finality = PropertyService::getFinalityByRouteName(Route::currentRouteName());

        $firstSelectedLocationLabel = null;

        if (isset($selectedLocations[0])) {
            $firstSelectedLocationLabel = $selectedLocations[0]['label'];
        }

        $pageTitle = PropertyService::getPropertyListPageTitle(
            $propertyTypeId,
            $finality,
            $firstSelectedLocationLabel
        );

        $bedrooms = explode(',', $request->dormitorios);
        $bathrooms = explode(',', $request->wc);
        $parkingLots = explode(',', $request->vagas);

        return view('site.properties.index', [
            'propertyCode' => $request->id ?? null,
            'finality' => $finality === 'buy' ? 1 : 2,
            'acceptExchange' => $request->aceita_permuta ?? null,
            'propertyTypes' => $propertyTypes->toArray(),
            'video360' => $request->video_360 ?? null,
            'priceMin' => $priceMinAndMax['pricemin'],
            'priceMax' => $priceMinAndMax['pricemax'],
            'includeIptuAndCond' => $request->incluir_iptu_e_cond ?? null,
            'parkingLots' => $parkingLots,
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'areamin' => $request->areamin ?? null,
            'areamax' => $request->areamax ?? null,
            'features' => $request->features ?? null,
            'proximities' => $request->proximidades ?? null,
            'location' => $request->location ?? null,
            'sortby' => $request->sortby ?? null,
            'propertyTypesOptions' => PropertyService::getPropertyTypes(),
            'featuresOptions' => FeatureService::getFeatures(),
            'selectedLocations' => json_encode($selectedLocations),
            'pageTitle' => $pageTitle
        ]);
    }

    public function show(Imovel $imovel, Request $request)
    {
        if (Slug::adjustShowURLSlug($imovel, $request, PropertyService::getPropertySlugInfo($imovel))) {
            return redirect($imovel->show_link);
        }

        $finalidadeId = $request->finalidade_id ?? 'default';
        $cacheKey = "imovel_show_{$imovel->id}_finalidade_{$finalidadeId}";
        $cacheDuration = now()->addMinutes(60);

        $publicData = Cache::remember($cacheKey, $cacheDuration, function () use ($imovel, $request, $finalidadeId, $cacheKey) {

            // Log::info('CACHE MISS - Função: show - Chave: ' . $cacheKey);

            $property = Imovel::disponivelNoSite()->with('atributos:nome')->where('imoveis.id', $imovel->id)->first();

            if (!$property) {
                return null;
            }

            $valorFormatado = null;
            $promotion = false;
            if (isset($property->valor_promo) && $property->valor_promo != null) {
                $valorVenda = floatval(str_replace(['.', ','], ['', '.'], $property->valor_venda));
                $valorPromo = floatval($property->valor_promo);
                $valorNumerico = floatval($property->valor_promo);
                $valorFormatado = number_format($valorNumerico, 2, ',', '.');
                $promotion = $valorPromo > 0 && $valorPromo < $valorVenda;
            }

            $atributos = $property->atributos->pluck('nome')->toArray();

            $transformedProperty = PropertyService::transformSiteSelectedPropertyData($property);
            $broker = PropertyService::getPropertyBroker($transformedProperty, $finalidadeId);

            if (!$broker || !isset($broker['id'])) {
                return null;
            }
            $whatsapp = PropertyService::getPropertyWhatsappNumber($broker, $transformedProperty->agencia_id);
            if ($whatsapp['original'] === '') {
                return null;
            }

            $activePriceTab = PropertyService::selectedPropertyActivePriceTab(
                $transformedProperty['finalidade_id'],
                $finalidadeId !== 'default' ? $finalidadeId : null
            );

            return [
                'property' => $transformedProperty,
                'activePriceTab' => $activePriceTab,
                'whatsapp' => $whatsapp,
                'brokerId' => $broker['id'],
                'pageTitle' => PropertyService::selectedPropertyPageTitle($transformedProperty, $activePriceTab),
                'propertyTitle' => PropertyService::selectedPropertyTitle($transformedProperty),
                'propertyAddress' => PropertyService::selectedPropertyAddress($transformedProperty),
                'propertyComercialType' => PropertyService::getPropertyComercialType($transformedProperty),
                'shouldDisplayTotalArea' => PropertyService::shouldDisplayTotalArea($transformedProperty),
                'attributes' => $atributos,
                'valorFormatado' => $valorFormatado,
                'promotion' => $promotion
            ];
        });

        if ($publicData === null) {
            abort(404);
        }

        PropertyService::handlePropertyViewRegistration($imovel->id, $request->ip());

        $propertyRecentlyViewsCount = PropertyService::propertyRecentlyViewsCount($imovel->id);
        $shouldDisplayFavoriteButton = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');

        $dataForView = array_merge($publicData, [
            'darkMenu' => false,
            'propertyIsInHighDemand' => PropertyService::propertyIsInHighDemand($propertyRecentlyViewsCount),
            'shouldDisplayFavoriteButton' => $shouldDisplayFavoriteButton,
            'propertyFavorited' => $shouldDisplayFavoriteButton
                ? PropertyService::propertyIsFavoritedByUser($publicData['property'], auth()->user())
                : false,
            'propertyRecentlyViewsCount' => $propertyRecentlyViewsCount,
        ]);

        return view('site.properties.show', $dataForView);
    }
}
