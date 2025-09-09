<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Property\WhatsappSendContactRequest;
use App\Models\CRM\Imovel;
use App\Services\FacService;
use App\Services\PropertyService;
use App\Services\LastroService;

class PropertyWhatsappSendContactController extends Controller
{
    public function __invoke(WhatsappSendContactRequest $request)
    {
        $requestData = $request->validated();

        if (isset($requestData['name']))
            $requestData['name'] = removeMaliciousCharacters($requestData['name']);

        if (isset($requestData['email']))
            $requestData['email'] = removeMaliciousCharacters($requestData['email']);

        if (isset($requestData['phone']))
            $requestData['phone'] = removeMaliciousCharacters($requestData['phone']);

        if (isset($requestData['obs']))
            $requestData['obs'] = removeMaliciousCharacters($requestData['obs']);

        //if ($requestData['finalidade_id'] == 1) {
        $requestData['lead_origin'] = 'whatsapp_contact_form';
        $requestData['obs'] = 'Novo contato de WhatsApp';
        //Send lead to Laís
        LastroService::sendLead($requestData);
        /*  } else {
            $property = Imovel::findOrFail($requestData['imovel_id']);
            $broker = PropertyService::getPropertyBroker($property, $requestData['finalidade_id']);
            FacService::create([
                'imovel_id' => $requestData['imovel_id'],
                'finalidade_id' => $requestData['finalidade_id'],
                'corretor_id' => $broker->id,
                'name' => $requestData['name'],
                'email' => $requestData['email'],
                'phone' => cleanMask($requestData['phone'], ['(', ')', ' ', '-']),
                'obs' => 'Novo contato de WhatsApp'
            ]);
        } */

        return response()->json([
            'message' => 'Contato enviado com sucesso! O Capitão entrará em contato em 15 segundos via whatsapp.',
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone' => $requestData['phone'],
            'imovel_id' => $requestData['imovel_id'],
        ], 200);
    }
}
