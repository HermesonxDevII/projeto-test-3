<?php

namespace App\Services;

use App\Models\IncomingLead;
use App\Models\CRM\{Imovel, Equipe};
use App\Models\MessageSentBroker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\RequestException;

class IncomingLeadChannelsService
{
    public static function leadCreate($data)
    {
        $property = Imovel::find($data['imovel_id']);

        $brokerId = NULL;

        if (isset($data['broker_id']) && $data['broker_id']) {
            $brokerId = $data['broker_id'];
        } elseif ($property) {
            $broker = PropertyService::getPropertyBroker($property, $data['finalidade_id']);
            if ($broker)
                $brokerId = $broker->id;
        }

        DB::beginTransaction();
        try {
            $data = [
                'type_media_id' => $data['tipo_midia_id'] ?? 29,
                'media_id' => $data['midia_id'] ?? 19,
                'property_id' => $data['imovel_id'] ?? NULL,
                'name' => $data['name'] ?? NULL,
                'email' => $data['email'] ?? NULL,
                'phone' => $data['phone'] ?? NULL,
                'obs' => $data['obs'] ?? NULL,
                'fac_status_id' => 7,
                'user_id' => getCrmSiteUserId() ?? NULL,
                'broker_id' => $brokerId ?? NULL,
                'purpose_id' => $data['finalidade_id'] ?? NULL,
                'lead_origin' => $data['lead_origin'] ?? NULL,
                'agency_id' =>  $data['agency_id'] ?? NULL,
                'temperature' =>  $data['temperature'] ?? NULL,
                'request' =>  $data['request'] ?? NULL
            ];
            IncomingLead::create($data);
            DB::commit();
        } catch (\Throwable $th) {
            Log::alert("IncomingLeadChannelsService::leadCreate: " . $th->getMessage());
            DB::rollback();
        }
    }

    public static function sendWhatsAppMessageToBroker($data)
    {
        if (!isset($data['property_id']))
            $data['property_id'];

        try {
            $property = Imovel::where('id', $data['property_id'])->first();

            if (!$property)
                return;

            $enderecoCompleto = '';

            if ($property->endereco_logradouro != '')
                $enderecoCompleto = $property->endereco_logradouro;

            if ($property->endereco_numero != '')
                $enderecoCompleto .= ", $property->endereco_numero";

            if ($property->endereco_complemento != '')
                $enderecoCompleto .= " -  $property->endereco_complemento";

            if ($property->endereco_bairro != '')
                $enderecoCompleto .= ", $property->endereco_bairro";

            if ($property->endereco_cidade != '')
                $enderecoCompleto .= " -  $property->endereco_cidade";

            if ($property->endereco_uf != '')
                $enderecoCompleto .= " ($property->endereco_uf)";

            //Params Template {{1}}...
            $params = [
                $data['name'],
                $data['number'],
                $data['email'],
                $data['origin'],
                $data['fac_id'],
                $data['property_id'],
                'http://app.mirantte.net.br/imovel/show/' . $data['property_id'],
                $enderecoCompleto,
                $data['obs']
            ];

            //tipo_midia_id = 29 (internet)
            foreach ($property->imovelMidia->where('tipo_midia_id', 29) as $imovelMidia) {
                $broker = $imovelMidia->usuario;
                $manager = Equipe::select('equipes.id as team_id', 'equipes.nome as team_name', 'equipes.user_id as m_id', 'users.celular as whatsApp', 'users.nome', 'users.email')
                    ->join('equipe_membros', 'equipe_membros.equipe_id', '=', 'equipes.id')
                    ->join('users', 'users.id', '=', 'equipes.user_id')
                    ->where('equipe_membros.user_id', '=', $broker->id)
                    ->first();

                //Send message to Broker     
                $data['type'] = 'broker';
                $data['broker_id'] = $broker->id;
                $params[8] = '[Mensagem de Teste] para Corretor: ' . $broker->nome;
                //Self::sendMessage($broker->nome, $broker->celular, $broker->email, $params, $data);

                //Send message to Manager  
                $data['type'] = 'manager';
                $data['manager_id'] = $manager->m_id;
                $data['team_id'] = $manager->team_id;
                $params[8] = '[Mensagem de Teste] para Gerente: ' . $manager->nome . ' (' . $manager->team_name . ')';
                //Self::sendMessage($manager->nome, $manager->whatsApp, $manager->email, $params, $data);
                //sleep(3);
            }
        } catch (\Throwable $th) {
            Log::alert("IncomingLeadChannelsService::sendWhatsAppMessageToBroker2: " . $th->getMessage());
            return response()->json([$th->getMessage()], 422);
        }
    }

    public static function sendMessage($name, $number, $email, $params, $data)
    {
        $items = '';
        foreach ($params as $value) {
            $items .= '"' . $value . '",';
        }

        $items = '[' . substr($items, 0, -1) . ']';

        $number  = cleanMask($number, ['(', ')', ' ', '-', ',']);
        $number = '+5511996310270';

        $body = '{
            "phone_number":  "' . $number . '",
            "name": "' . $name . '",
            "company_id": "5e5afa32-49b2-4d4b-b2bc-6fbd117b9079",
            "messages": 
            {
                "type": "hsm",                        
                "content": {
                    "hsm_id": "",
                    "template_id":"316e7a6c-d47b-4330-8a1c-aeecafea8524",
                    "params": ' . $items . '
                }
            }
        }';

        $leadNumber = cleanMask($data['number'], ['(', ')', ' ', '-', ',']);

        $data['status'] = 'success';
        $data['body'] = $body;
        $data['name'] = $name;
        $data['email'] = $email;
        $data['lead_number'] = $leadNumber;
        $data['number'] = $number;

        $messageBroker = MessageSentBroker::where('lead_number', $leadNumber)->where('property_id', $data['property_id']);

        if (isset($data['manager_id']))
            $messageBroker->where('manager_id', $data['manager_id']);
        else
            $messageBroker->where('broker_id', $data['broker_id']);

        if (!$messageBroker->exists()) {
            $url = 'https://api.talklead.com.br/api/single/outgoing';
            $response = Http::accept('application/json')->withHeaders([
                'Accept' => "application/json"
            ])->withBody($body, 'application/json')->post($url);
            $response->throw(function ($response, $e) use ($data) {
                $statusCode = json_encode($response->status());
                if (substr($statusCode, 0, 1) != 2) {
                    $data['status'] = 'error';
                    $data['error_description'] = $e->getMessage();
                    MessageSentBroker::create($data);
                    return;
                }
            })->json();
            MessageSentBroker::create($data);
        }
    }
}
