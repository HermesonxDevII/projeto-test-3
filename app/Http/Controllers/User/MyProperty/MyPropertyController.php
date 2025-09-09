<?php

namespace App\Http\Controllers\User\MyProperty;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\CRM\Imovel;
use App\Services\MyPropertyService;
use App\Services\PropertyService;

class MyPropertyController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();
        $userHasProperties = MyPropertyService::userHasProperties($authUser);
        $myPropertiesPageInfo = MyPropertyService::getMyPropertiesPageInfo($authUser, $userHasProperties);

        return view('user.my-properties.index', [
            'userHasProperties' => $userHasProperties,
            'infoTitle' => $myPropertiesPageInfo['title'],
            'infoDescription' => $myPropertiesPageInfo['description'],
            'myPropertiesViewsCount' => MyPropertyService::getMyPropertiesViewsCount($authUser),
            'myPropertiesContactsCount' => MyPropertyService::getMyPropertiesContactsCount($authUser),
            'myProperties' => MyPropertyService::getUserProperties($authUser)
        ]);
    }

    public function show(Imovel $imovel)
    {
        $authUser = auth()->user();

        abort_if($authUser->email !== $imovel->proprietario_email, 404);
        
        $broker = PropertyService::getPropertyBroker($imovel);

        abort_if(!$broker, 404);

        $broker->phone_formatted = '';

        if ($broker->celular) {
            $broker->phone_formatted = strlen($broker->celular) === 11
                ? mask($broker->celular, '(##) #####-####')
                : mask($broker->celular, '(##) ####-####');
        }

        $agency = Agency::where('agency_crm_id', $imovel->agencia_id)->first();

        abort_if(!$agency || !$agency->whatsapp, 404);

        return view('user.my-properties.show', [
            'viewsCount' => PropertyService::propertyViewsCount($imovel->id),
            'broker' => $broker,
            'agency' => $agency,
            'propertySiteUrl' => $imovel->show_link,
            'propertyRequestChangesUrl' => route('user.my-properties.request-changes', $imovel->id)
        ]);
    }
}
