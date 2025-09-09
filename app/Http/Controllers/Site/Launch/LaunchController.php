<?php

namespace App\Http\Controllers\Site\Launch;

use App\Http\Controllers\Controller;
use App\Models\CRM\Imovel;
use App\Models\Launch;
use App\Services\{PropertyService, UserService, LaunchService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LaunchController extends Controller
{

    public function index()
    {
        $bairros = LaunchService::getMostSeen(4850);
        return view('site.launch.index', [
            'bairros' => $bairros,
        ]);
    }

    public function show(Imovel $imovel, Request $request)
    {
        $cacheKey = "imovel_show_{$imovel->id}_launch";

        $cacheDuration = now()->addMinutes(60);

        $cachedData = Cache::remember($cacheKey, $cacheDuration, function () use ($imovel) {
            $property = Imovel::where('imoveis.id', $imovel->id)->first();
            if (!$property) {
                return null;
            }

            $launch = Launch::where('property_crm_id', $imovel->id)->where('status', 1)->first();
            if (!$launch) {
                return ['property' => $property, 'launch' => null];
            }

            $transformedProperty = PropertyService::transformSiteSelectedPropertyData($property);
            $pageTitle = LaunchService::selectedLaunchPageTitle($transformedProperty);
            $propertyTitle = PropertyService::selectedPropertyTitle($transformedProperty);
            $propertyAddress = PropertyService::selectedPropertyAddress($transformedProperty);

            return [
                'property' => $transformedProperty,
                'launch' => $launch,
                'pageTitle' => $pageTitle,
                'propertyTitle' => $propertyTitle,
                'propertyAddress' => $propertyAddress,
            ];
        });

        if (!$cachedData || !$cachedData['property']) {
            abort(404);
        }

        if (!$cachedData['launch']) {
            return redirect($imovel->show_link);
        }

        $property = $cachedData['property'];
        $launch = $cachedData['launch'];
        $pageTitle = $cachedData['pageTitle'];
        $propertyTitle = $cachedData['propertyTitle'];
        $propertyAddress = $cachedData['propertyAddress'];

        $broker = PropertyService::getPropertyBroker($property, $request->finalidade_id);
        if (!$broker) {
            abort(404);
        }

        PropertyService::handlePropertyViewRegistration($property->id, $request->ip());

        $shouldDisplayFavoriteButton = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');
        $propertyFavorited = $shouldDisplayFavoriteButton
            ? PropertyService::propertyIsFavoritedByUser($property, auth()->user())
            : false;


        return view('site.launch.show', [
            'darkMenu' => false,
            'property' => $property,
            'brokerId' => $broker['id'],
            'shouldDisplayFavoriteButton' => $shouldDisplayFavoriteButton,
            'propertyFavorited' => $propertyFavorited,
            'pageTitle' => $pageTitle,
            'propertyTitle' => $propertyTitle,
            'propertyAddress' => $propertyAddress,
            'launch' => $launch
        ]);
    }
}
