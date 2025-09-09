<?php

namespace App\Http\Controllers\Site\Launch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Site\Launch\LaunchSendInterestRequest;
use App\Models\CRM\Imovel;
use App\Services\FacService;
use App\Services\PropertyService;
use App\Services\VistaService;

class LaunchSendInterestController extends Controller
{
    public function __invoke(LaunchSendInterestRequest $request)
    {
        $requestData = $request->validated();
        
        $property = Imovel::findOrFail($requestData['imovel_id']);
        $broker = PropertyService::getPropertyBroker($property, 1);
        $obs = "Tenho interesse no imóvel COD {$requestData['imovel_id']}";

        $facCreated = FacService::create([
            'imovel_id' => $requestData['imovel_id'],
            'finalidade_id' => 1,//venda
            'corretor_id' => $broker->id,
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone' => cleanMask($requestData['phone'], ['(', ')', ' ', '-']),
            'obs' => $obs
        ]);

        if ($facCreated) {
            VistaService::createRealEstateBusinessByFac($facCreated);
        }

        return response()->json([
            'message' => 'Solicitação de interesse efetuada com sucesso. Aguarde o contato do corretor!'
        ], 200);
    }
}
