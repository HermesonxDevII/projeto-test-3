<?php

namespace App\Services;

use App\Models\CRM\{
    Imovel, 
    Equipe, 
    FacAtendimento, 
    ImovelMidia, 
    Usuario
};
use App\Models\MessageSentBroker;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class TalkLeadService
{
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

            foreach ($property->imovelMidia as $imovelMidia) {
                $broker = $imovelMidia->usuario;
                $manager = Equipe::select('equipes.id as team_id', 'equipes.nome as team_name', 'equipes.user_id as m_id', 'users.celular as whatsApp', 'users.nome', 'users.email')
                    ->join('equipe_membros', 'equipe_membros.equipe_id', '=', 'equipes.id')
                    ->join('users', 'users.id', '=', 'equipes.user_id')
                    ->where('equipe_membros.user_id', '=', $broker->id)
                    ->first();

                //Send message to Broker     
                $data['type'] = 'broker';
                $data['broker_id'] = $broker->id;
                $data['team_id'] = NULL;
                $params[8] = '[Mensagem de Teste] para Corretor: ' . $broker->nome;
                Self::sendMessage($broker->nome, $broker->celular, $broker->email, $params, $data);

                sleep(1);

                if (isset($manager->team_id)) {
                    //Send message to Manager  
                    $data['type'] = 'manager';
                    $data['manager_id'] = $manager->m_id;
                    $data['team_id'] = $manager->team_id;
                    $params[8] = '[Mensagem de Teste] para Gerente: ' . $manager->nome . ' (' . $manager->team_name . ')';
                    Self::sendMessage($manager->nome, $manager->whatsApp, $manager->email, $params, $data);
                }
            }
        } catch (\Throwable $th) {
            Log::alert("TalkLeadService::sendWhatsAppMessageToBroker: " . $th->getMessage());
            return response()->json([$th->getMessage()], 422);
        }
    }

    public static function sendWhatsAppMessageToManagerAndBroker($data)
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

            $broker = Usuario::find($data['broker_id']);
            $fac = FacAtendimento::find($data['fac_id']);
            $collab = ImovelMidia::where('imovel_id', $data['property_id'])
                ->where('tipo_midia_id', '=', $fac->tipo_midia_id)
                ->where('finalidade_id', '=', $fac->finalidade_id)
                ->whereNull('deleted_at')
                ->first()
                ->usuario;

            $data['type'] = 'broker';
            $data['broker_id'] = $broker->id;
            $data['team_id'] = NULL;
            $params[8] = '[Mensagem de Teste] para Corretor: ' . $broker->nome;

            Self::sendMessage($broker->nome, $broker->celular, $broker->email, $params, $data);

            if ($collab->id != $broker->id) {
                sleep(1);
                $data['type'] = 'collab';
                $data['broker_id'] = $collab->id;
                $params[8] = '[Mensagem de Teste] para Colaborador: ' . $collab->nome;

                Self::sendMessage($collab->nome, $collab->celular, $collab->email, $params, $data);
            }

            // Corretores de midia
            $propertyMedias = ImovelMidia::where('imovel_id', $data['property_id'])
                ->whereNotIn('usuario_id', [$broker->id, $collab->id])
                ->get();

            foreach ($propertyMedias as $media) {
                if ($media->tipo_midia_id == $fac->tipo_midia_id && $media->finalidade_id == $fac->finalidade_id && $media->usuario) {
                    sleep(1);
                    $data['type'] = 'media_broker';
                    $data['broker_id'] = $media->usuario->id;
                    $params[8] = '[Mensagem de Teste] para Corretores de mídias: ' . $media->usuario->nome;

                    Self::sendMessage($media->usuario->nome, $media->usuario->celular, $media->usuario->email, $params, $data);
                }
            }

            $manager = Equipe::select('equipes.id as team_id', 'equipes.nome as team_name', 'equipes.user_id as m_id', 'users.celular', 'users.nome', 'users.email')
                ->join('equipe_membros', 'equipe_membros.equipe_id', '=', 'equipes.id')
                ->join('users', 'users.id', '=', 'equipes.user_id')
                ->where('equipe_membros.user_id', '=', $broker->id)
                ->first();

            if ($manager) {
                $data['type'] = 'manager';
                $data['manager_id'] = $manager->m_id;
                $data['team_id'] = $manager->team_id;
                $params[8] = '[Mensagem de Teste] para Gerente: ' . $manager->nome . ' (' . $manager->team_name . ')';

                sleep(1);

                Self::sendMessage($manager->nome, $manager->celular, $manager->email, $params, $data);
            }
        } catch (\Throwable $th) {
            Log::alert("TalkLeadService::sendWhatsAppMessageToBroker: " . $th->getMessage());
            return response()->json([$th->getMessage()], 422);
        }
    }

    public static function sendMessage($name, $number, $email, $params, $data)
    {
        return; // Cancelar envio de mensagens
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

        $leadNumber = '';

        if ($data['number'] != "")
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

        $messageSentBrokerData['name'] = $data['name'];
        $messageSentBrokerData['email'] = $data['email'];
        $messageSentBrokerData['number'] = $data['number'];
        $messageSentBrokerData['lead_number'] = $data['lead_number'];
        $messageSentBrokerData['broker_id'] = $data['broker_id'];
        $messageSentBrokerData['property_id'] = $data['property_id'];
        $messageSentBrokerData['team_id'] = $data['team_id'];
        $messageSentBrokerData['manager_id'] = (isset($data['manager_id'])) ? $data['manager_id'] : NULL;
        $messageSentBrokerData['fac_id'] = $data['fac_id'];
        $messageSentBrokerData['body'] = $data['body'];
        $messageSentBrokerData['origin'] = $data['origin'];
        $messageSentBrokerData['type'] = $data['type'];
        $messageSentBrokerData['status'] = $data['status'];
        $messageSentBrokerData['channel'] = 2; // 2 = WhatsApp

        if (!$messageBroker->exists()) {
            $url = 'https://api.talklead.com.br/api/single/outgoing';
            $response = Http::accept('application/json')->withHeaders([
                'Accept' => "application/json"
            ])->withBody($body, 'application/json')->post($url);
            $response->throw(function ($response, $e) use ($messageSentBrokerData) {
                $statusCode = json_encode($response->status());
                if (substr($statusCode, 0, 1) != 2) {
                    $messageSentBrokerData['status'] = 'error';
                    $messageSentBrokerData['error_description'] = $e->getMessage();
                    MessageSentBroker::create($messageSentBrokerData);
                    return;
                }
            })->json();

            MessageSentBroker::create($messageSentBrokerData);
        }
    }
}
