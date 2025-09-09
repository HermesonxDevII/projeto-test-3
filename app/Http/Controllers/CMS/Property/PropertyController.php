<?php

namespace App\Http\Controllers\CMS\Property;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

use App\Models\CRM\{Imovel, Cidade, CategoriaTipoImovel};
use App\Services\{PropertyService, UserService};

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $propertyTypes = PropertyService::getPropertyTypes();
        $cities = Cidade::all();

        return view('cms.properties.index', [
            'darkMenu' => true,
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
        ]);
    }

    public function show($propertyId, Request $request)
    {
        $property = Imovel::disponivelNoSite()->where('imoveis.id', $propertyId)->first();

        if (!$property) {
            abort(404);
        }

        $property = PropertyService::transformSiteSelectedPropertyData($property);

        $broker = PropertyService::getPropertyBroker($property);

        if (!$broker) {
            abort(404);
        }

        $whatsapp = PropertyService::getPropertyWhatsappNumber($broker, $property->agencia_id);

        if ($whatsapp['original'] === '') {
            abort(404);
        }

        $propertyRecentlyViewsCount = PropertyService::propertyRecentlyViewsCount($propertyId);
        $propertyViewsCount = PropertyService::propertyViewsCount($propertyId);
        $propertyFavoritesCount = PropertyService::propertyFavoritesCount($propertyId);

        $shouldDisplayFavoriteButton = auth()->check() && UserService::userRoleIs(auth()->user(), 'site');

        return view('cms.properties.show', [
            'darkMenu' => false,
            'property' => $property,
            'propertySiteUrl' => $property->show_link,
            'activePriceTab' => PropertyService::selectedPropertyActivePriceTab(
                $property['finalidade_id'],
                $request->finalidade_id ?? null
            ),
            'whatsapp' => $whatsapp,
            'brokerId' => $broker['id'],
            'propertyIsInHighDemand' => PropertyService::propertyIsInHighDemand($propertyRecentlyViewsCount),
            'shouldDisplayFavoriteButton' => $shouldDisplayFavoriteButton,
            'propertyRecentlyViewsCount' => $propertyRecentlyViewsCount,
            'propertyViewsCount' => $propertyViewsCount,
            'propertyFavoritesCount' => $propertyFavoritesCount,
        ]);
    }

    public function store(Request $request) 
    {
        $request->validate([
            'codigos' => 'required|string',
        ], [
            'codigos.required' => 'O campo de códigos é obrigatório.',
        ]);

        $codigos = $request->input('codigos');
        $arrayCodigos = array_filter(array_map('trim', explode(',', $codigos)));

        foreach($arrayCodigos as $imovel_id) {
            if (!is_numeric($imovel_id)) continue;

            $imovel = Imovel::disponivelNoSite()
                ->semDescartados()
                ->where('imoveis.id', $imovel_id)
                ->first();
            
            if ($imovel) {
                $imovel->update(['ACEITA_PERMUTA' => 1]);
            }

        }

        return redirect()->back()->with('success', 'Incluído com sucesso');

    }
}
