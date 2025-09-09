<?php

namespace App\Http\Controllers\Loft;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\{LoftToken, LoftLead};
use App\Models\CRM\{Imovel, FacPlantaoVirtual, Usuario};
use App\Services\{LoftTokenService, FacService, LastroService, PropertyService};

class ReceiveVisitController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $requestData = $this->validate($request, [
            'visitId' => 'required|min:1|max:255'
        ]);

        $visitId = $requestData['visitId'];

        $token = LoftToken::where('environment', '=', 'production')->first()->access_token;

        $response = Http::acceptJson()->withHeaders([
            'Authorization' => "Bearer $token"
        ])->get("https://integrations.loft.com.br/api/v1/visits/$visitId")
            ->json();

        if (isset($response['statusCode']) && $response['statusCode'] == 401) { //Not authenticated
            $token = LoftTokenService::storeToken('production');

            $response = Http::acceptJson()->withHeaders([
                'Authorization' => "Bearer $token"
            ])->get("https://integrations.loft.com.br/api/v1/visits/$visitId")
                ->json();
        }

        if (isset($response['statusCode']) && $response['statusCode'] == 404) { //Not Found
            return response()->json('Visita não encontrada', 404);
        }

        /* if (!isset($response['email'])) {
            $response['Descricao'] = "Email do lead não retornado pela Api.";

            return response()->json($response, 404);
        } */

        $facObs = FacService::formatObservation($visitId, $response);

        if (isset($response['agencyListingId'])) {

            $property = Imovel::find($response['agencyListingId']);

            if (!$property) {
                $response['Descricao'] = "Imóvel não encontrado na base dados da Mirantte.";

                return response()->json($response, 404);
            }

            $broker = PropertyService::getPropertyBroker($property, 1);

            if (!$broker) {
                $response['Descricao'] = "Corretor não encontrado na base dados da Mirantte.";

                return response()->json($response, 404);
            }

            $brokerId = $broker->id;
        } else {
            $brokerVirtualRoom = FacPlantaoVirtual::query()
                ->select('fac_plantao_virtual.*')
                ->where('fac_plantao_virtual.created_at', '>', date('Y-m-d 00:00:00'))
                ->when(
                    isset($response['address']['city']) && $response['address']['city'] == 'Guarulhos',
                    function ($query) {
                        return $query->join(
                            'users',
                            'fac_plantao_virtual.corretor_id',
                            'users.id'
                        )
                            ->join(
                                'equipe_membros',
                                'users.id',
                                'equipe_membros.user_id'
                            )
                            ->join(
                                'equipes',
                                'equipe_membros.equipe_id',
                                'equipes.id'
                            )
                            ->where('equipes.agencia_id', 12);
                    }
                )
                ->inRandomOrder()
                ->first();

            if (!isset($brokerVirtualRoom)) {
                $response['Descricao'] = "Sala virtual vazia.";

                return response()->json($response, 404);
            }

            $virtual_room = 1;
            $brokerId = $brokerVirtualRoom->corretor_id;
        }

        $leadCreated = LoftLead::create([
            'visit_id' => $visitId,
            'imovel_id' => (isset($response['agencyListingId'])) ? $response['agencyListingId'] : "",
            'lead_email' => (isset($response['email'])) ? $response['email'] : "",
            'broker_id' => (isset($brokerId)) ? $brokerId : "",
            'virtual_room' => (isset($virtual_room)) ? $virtual_room : ""
        ]);

        if (!$leadCreated) {
            $response['Descricao'] = "Erro ao criar lead.";

            return response()->json($response, 500);
        }

        $phone = data_get($response, 'phone');

        $data['broker_id'] = (isset($brokerId)) ? $brokerId : null;
        $data['tipo_midia_id'] = (isset($virtual_room)) ? 35 : 29;
        $data['midia_id'] = 102; //loft
        $data['imovel_id'] = data_get($response, 'agencyListingId');
        $data['finalidade_id'] = 1;
        $data['name'] = data_get($response, 'name');
        $data['email'] = data_get($response, 'email');
        $data['phone'] = cleanMask($phone, ['+55']);
        $data['obs'] = $facObs;
        $data['lead_origin'] = 'Loft';

        LastroService::sendLead($data, true);

        // $facCreated = FacService::create([
        //     'tipo_midia_id' => (isset($virtual_room)) ? 35 : 29,
        //     'midia_id'      => 102, //loft
        //     'imovel_id'     => $response['agencyListingId'],
        //     'finalidade_id' => 1,
        //     'corretor_id'   => (isset($brokerId)) ? $brokerId : null,
        //     'name'          => $response['name'],
        //     'email'         => (isset($response['email'])) ? $response['email'] : "",
        //     'phone'         => $response['phone'] ?? null,
        //     'obs'           => $facObs
        // ]);

        // if (!$facCreated) {
        //     $response['Descricao'] = "Erro ao criar FAC.";

        //     return response()->json($response, 500);
        // }

        $brokerPhoneNumber = Usuario::select("celular")->where('id', $brokerId)->first();

        if (isset($brokerPhoneNumber->celular) && $brokerPhoneNumber->celular != "") {
            Http::accept('application/json')->withHeaders([
                'Authorization' => "Bearer $token"
            ])->post("https://integrations.loft.com.br/api/v1/visits/$visitId/broker", [
                'phoneNumber'     => "+55$brokerPhoneNumber->celular"
            ]);
        }

        return response()->json('Solicitação enviada com sucesso!', 200);
    }
}
