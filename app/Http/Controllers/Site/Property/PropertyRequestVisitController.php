<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Property\RequestVisitRequest;
use App\Models\CRM\Imovel;
use App\Services\FacService;
use App\Services\PropertyService;
use App\Mail\PropertyAlert\PropertyOldAlertMail;
use App\Models\CRM\FacAtendimento;
use App\Services\VistaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class PropertyRequestVisitController extends Controller
{
    public function __invoke(RequestVisitRequest $request)
    {
        $requestData = $request->validated();

        $today = Carbon::today();

        $facCreatedToday = FacAtendimento::where('email', '=', $requestData['email'])
            ->where('imovel_id', '=', $requestData['imovel_id'])
            ->whereDate('created_at', $today)
            ->where('obs', 'LIKE', 'Solicitação de visita no site%')
            ->exists();

        if ($facCreatedToday) {
            return response()->json([
                'message' => 'Você já agendou uma visita para esse imóvel hoje. Aguarde a confirmação do corretor!'
            ], 200);
        }

        $obs = "Solicitação de visita no site - Data: {$requestData['date']} / Hora: {$requestData['hour']}";

        $property = Imovel::findOrFail($requestData['imovel_id']);

        $broker = PropertyService::getPropertyBroker($property, $requestData['finalidade_id']);

        // $oldUpdate = PropertyService::updatePropertyUserOld($property);

        $data = [
            'imovel_id' => $requestData['imovel_id'],
            'finalidade_id' => $requestData['finalidade_id'],
            'corretor_id' => $broker->id,
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone' => cleanMask($requestData['phone'], ['(', ')', ' ', '-']),
            'obs' => $obs
        ];

        $facCreated = FacService::create($data);

        if ($facCreated) {
            VistaService::createRealEstateBusinessByFac($facCreated);
        }

        // if (!$oldUpdate) {
        //     $facCreated = FacService::create($data);

        //     if ($facCreated) {
        //         VistaService::createRealEstateBusinessByFac($facCreated);
        //     }
        // } else {
        //     if (isset($broker->email)) {
        //         $broker = PropertyService::getPropertyBroker($property, $requestData['finalidade_id']);
        //         Mail::to($broker->email)->queue(new PropertyOldAlertMail(
        //             $data
        //         ));
        //     }
        // }

        return response()->json([
            'message' => 'Solicitação efetuada com sucesso. Aguarde a confirmação do corretor!'
        ], 200);
    }
}
