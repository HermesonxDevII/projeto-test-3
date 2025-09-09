<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Property\SendContactRequest;
use App\Services\FacService;
use App\Models\CRM\Imovel;
use App\Services\PropertyService;
use App\Mail\PropertyAlert\PropertyOldAlertMail;
use Illuminate\Support\Facades\Mail;
use App\Services\LastroService;

class PropertySendContactController extends Controller
{
    public function __invoke(SendContactRequest $request)
    {
        $requestData = $request->validated();

        $requestData['name'] = removeMaliciousCharacters($requestData['name']);
        $requestData['email'] = removeMaliciousCharacters($requestData['email']);
        $requestData['phone'] = removeMaliciousCharacters($requestData['phone']);
        $requestData['message'] = removeMaliciousCharacters($requestData['message']);

        $obs = "Contato enviado do site - mensagem: {$requestData['message']}";
        /*$property = Imovel::findOrFail($requestData['imovel_id']);
         $oldUpdate = PropertyService::updatePropertyUserOld($property);
        if ($requestData['finalidade_id'] == 1) { */
        $requestData['lead_origin'] = 'contact_form';
        $requestData['obs'] = $obs;
        //Send lead to Laís
        LastroService::sendLead($requestData);
        /* } else {
            if (!$oldUpdate) {
                FacService::create([
                    'imovel_id' => $requestData['imovel_id'],
                    'finalidade_id' => $requestData['finalidade_id'],
                    'corretor_id' => $requestData['corretor_id'],
                    'name' => $requestData['name'],
                    'email' => $requestData['email'],
                    'phone' => cleanMask($requestData['phone'], ['(', ')', ' ', '-']),
                    'obs' => $obs
                ]);
            } else {
                $broker = PropertyService::getPropertyBroker($property, $requestData['finalidade_id']);
                if (isset($broker->email)) {
                    $data = [
                        'imovel_id' => $requestData['imovel_id'],
                        'finalidade_id' => $requestData['finalidade_id'],
                        'corretor_id' => $broker->id,
                        'name' => $requestData['name'],
                        'email' => $requestData['email'],
                        'phone' => cleanMask($requestData['phone'], ['(', ')', ' ', '-']),
                        'obs' => $obs
                    ];

                    Mail::to($broker->email)->queue(new PropertyOldAlertMail(
                        $data
                    ));
                }
            }
        } */


        return response()->json([
            'message' => 'Solicitação efetuada com sucesso!',
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone' => $requestData['phone'],
            'imovel_id' => $requestData['imovel_id'],
        ], 200);
    }
}
