<?php

namespace App\Services;

use App\Models\CRM\FacAtendimento;
use App\Models\CRM\Usuario;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class VistaService
{
    private static $vistaUrl, $vistaKey;

    public static function createRealEstateBusinessByFac(FacAtendimento $fac)
    {
        $facIsValid = self::validateFacFields($fac);

        if (!$facIsValid) {
            return;
        }

        self::$vistaUrl = config('vista.url');
        self::$vistaKey = config('vista.key');

        $clientCode = '';
        $ownerCode = '';

        if ($fac->email) {
            $clientCode = self::getClientCodeByEmail($fac->email);
        }

        if (!$clientCode && $fac->email) {
            $ownerCode = self::getOwnerCodeByEmail($fac->email);
        }

        if (!$clientCode && $ownerCode) {
            $clientCode = self::addOwnerAsClientByCode($ownerCode, $fac);
        }

        if (!$clientCode) {
            $clientCode = self::createRealEstateClient($fac);
        }

        if (!$clientCode) {
            Log::error("Código do Cliente não encontrado. FAC: " . $fac->id);

            return;
        }

        $brokerVistaCode = self::getBrokerVistaCode($fac->corretor_id);

        if (!$brokerVistaCode) {
            Log::error("Código do Corretor não encontrado. FAC: " . $fac->id);

            return;
        }

        $realEstateBusinessCode = self::createRealEstateBusiness($fac, $clientCode, $brokerVistaCode);

        if (!$realEstateBusinessCode) {
            return;
        }

        if ($fac->imovel_id) {
            self::bindPropertyToRealEstateBusiness($fac, $realEstateBusinessCode);
        }

        if (filled($fac->obs) && Str::of($fac->obs)->trim()->isNotEmpty()) {
            self::createRealEstateBusinessActivity($fac, $realEstateBusinessCode, $clientCode, $brokerVistaCode);
        }
    }

    private static function getClientCodeByEmail(string $email)
    {
        $requestUrl = self::$vistaUrl . '/clientes/listar';

        $response = Http::acceptJson()->get($requestUrl, [
            'key' => self::$vistaKey,
            'pesquisa' => json_encode([
                "fields" => ["Codigo","Nome","EmailResidencial"],
                "filter" => ["EmailResidencial" => "$email"]
            ])
        ]);

        if (!$response->successful()) {
            Log::error("Falha ao buscar Cliente por email pela API do Vista.", [$response->body()]);

            return null;
        }

        if ($response->collect()->has('message')) {
            return null;
        }

        return data_get($response->collect()->last(), 'Codigo');
    }

    private static function getOwnerCodeByEmail(string $email)
    {
        $requestUrl = self::$vistaUrl . '/proprietarios/listar';

        $response = Http::acceptJson()->get($requestUrl, [
            'key' => self::$vistaKey,
            'pesquisa' => json_encode([
                "fields" => ["Codigo", "Nome", "EmailResidencial"],
                "filter" => ["EmailResidencial" => "$email"]
            ])
        ]);

        if (!$response->successful()) {
            Log::error("Falha ao buscar Proprietário por email pela API do Vista.", [$response->body()]);

            return null;
        }

        if ($response->collect()->has('message') || $response->collect()->isEmpty()) {
            return null;
        }

        return data_get($response->collect()->last(), 'Codigo');
    }

    private static function addOwnerAsClientByCode($ownerCode, $fac)
    {
        $requestUrl = self::$vistaUrl . '/proprietarios/atualizar?key=' . self::$vistaKey . '&proprietario=' . $ownerCode;

        $response = Http::acceptJson()->put($requestUrl, [
            "cadastro" => [
                "fields" => [
                    "Cliente" => "Sim",
                    "Interesse" => $fac->finalidade_id == 2 ? "Locação" : "Venda",
                    "SubtipoMidia" => data_get($fac, 'midia.nome'),
                    "VeiculoCaptacao" => $fac->tipo_midia_id == 35 ? "Plantão Virtual" : "Internet",
                ]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao atualizar Proprietário pela API do Vista. Proprietário: ' . $ownerCode, [$response->body()]);

            return null;
        }

        return $response->json('proprietario');
    }

    private static function createRealEstateClient($fac)
    {
        $requestUrl = self::$vistaUrl . '/clientes/detalhes?key=' . self::$vistaKey;

        $facPhoneNumber = self::formatPhoneNumber($fac->telefone);

        $interest = $fac->finalidade_id == 2 ? "Locação" : "Venda";

        $response = Http::acceptJson()->post($requestUrl, [
            "fields" => [
                "Nome" => $fac->nome,
                "FonePrincipal" => $facPhoneNumber,
                "EmailResidencial" => $fac->email,
                "Interesse" => $interest,
                "SubtipoMidia" => data_get($fac, 'midia.nome'),
                "VeiculoCaptacao" => $fac->tipo_midia_id == 35 ? "Plantão Virtual" : "Internet",
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao cadastrar Cliente pela API do Vista. FAC: ' . $fac->id, [$response->body()]);

            return null;
        }

        return $response->json('Codigo');
    }

    private static function formatPhoneNumber(string $phone)
    {
        $facPhoneNumber = preg_replace("/[^0-9]/", "", $phone); 

        return $facPhoneNumber && strlen($facPhoneNumber) < 10 
            ? "11{$facPhoneNumber}" : $facPhoneNumber;
    }

    private static function createRealEstateBusiness($fac, $clientCode, $brokerVistaCode)
    {
        $requestUrl = self::$vistaUrl . '/negocios/detalhes?key=' . self::$vistaKey;

        $pipeCode = $fac->finalidade_id == 2 ? 2 : 1;

        $name = "FAC {$fac->id}";

        $response = Http::acceptJson()->post($requestUrl, [
            "cadastro" => [
                "fields" => [
                    "NomeNegocio" => $name,
                    "VeiculoCaptacao" => $fac->tipo_midia_id == 35 ? "Plantão Virtual" : "Internet",
                    "CodigoCliente" => $clientCode,
                    "CorretorNegocio" => $brokerVistaCode,
                    "CodigoPipe" => $pipeCode,
                    "EtapaAtual" => $pipeCode == 2 ? "10" : "9",
                    "CodigoImovel" => $fac->imovel_id
                ]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao cadastrar Negócio pela API do Vista. FAC: ' . $fac->id, [$response->body()]);

            return null;
        }

        return $response->json('Codigo');
    }

    private static function createRealEstateBusinessActivity($fac, $realEstateBusinessCode, $clientCode, $brokerCode)
    {
        $requestUrl = self::$vistaUrl . '/negocios/atividades?key=' . self::$vistaKey;
        
        $response = Http::acceptJson()->post($requestUrl, [
            "cadastro" => [
                "fields" => [
                    "CodigoCliente" => $clientCode,
                    "Corretor" => $brokerCode,
                    "CodigoNegocio" => $realEstateBusinessCode,
                    "Assunto" => "Imóvel de interesse",
                    "Texto" => $fac->obs,
                    "Data" => now()->format('Y-m-d'),
                    "Hora" => now()->format('H:i'),
                    "TipoAtividade" => "Captação",
                    "Realizada" => "Sim",
                    "CodigoImovel" => $fac->imovel_id,
                    "VeiculoDeCaptacao" => "Internet"
                ]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao cadastrar Atividade no Negócio pela API do Vista. FAC: ' . $fac->id, [$response->body()]);

            return null;
        }

        return $response->json('NegocioId');
    }

    private static function getBrokerVistaCode(int $brokerId)
    {
        $broker = Usuario::find($brokerId);

        if (data_get($broker, 'cod_corretor_vista')) {
            return $broker->cod_corretor_vista;
        }

        $requestUrl = self::$vistaUrl . '/usuarios/listar';

        $response = Http::acceptJson()->get($requestUrl, [
            'key' => self::$vistaKey,
            'pesquisa' => [
                'fields' => ['Codigo','Nome'],
                'filter' => ['Nome' => $broker->username]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao encontrar Usuário pela API do Vista.', [$response->body()]);

            return null;
        }

        if ($response->collect()->isEmpty()) {
            Log::error('Usuário não encontrado pela API do Vista.', [$response->body()]);

            return null;
        }

        $brokerCode = data_get($response->collect()->first(), 'Codigo');
        
        if (!$brokerCode) {
            Log::error('Falha ao buscar Código do usuário pela API do Vista.', [$response->body()]);
            
            return null;
        }

        $broker->cod_corretor_vista = $brokerCode;
        $broker->save();
        
        return $brokerCode;
    }

    private static function bindPropertyToRealEstateBusiness($fac, $realEstateBusinessCode)
    {
        $requestUrl = self::$vistaUrl . '/negocios/imoveis?key=' . self::$vistaKey . '&codigo_negocio=' . $realEstateBusinessCode;

        $response = Http::acceptJson()->post($requestUrl, [
            "cadastro" => [
                "fields" => [
                    "imoveis" => [
                        [
                            "imovel" => $fac->imovel_id,
                            "codigo_imobiliaria" => "8716"
                        ]
                    ]
                ]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Falha ao vincular Imóvel ao Negócio pela API do Vista. FAC: ' . $fac->id, [$response->body()]);

            return false;
        }

        $bindedPropertyCode = empty($response->json('imoveisInseridos'))
            ? $response->json('imoveisRepetidos.0.codigoImovel')
            : $response->json('imoveisInseridos.0.codigoImovel');

        if ($bindedPropertyCode == $fac->imovel_id) {
            return true;
        }

        return false;
    }

    private static function validateFacFields($fac)
    {
        $errors = [];

        if (!$fac->nome) {
            $errors['nome'] = "O campo 'nome' é obrigatório.";
        }

        if (!$fac->telefone) {
            $errors['telefone'] = "O campo 'telefone' é obrigatório.";
        }

        if (!empty($errors)) {
            Log::error('Erro na validação de dados para criação de Negócios pela API do Vista. FAC: ' . $fac->id, $errors);

            return false;
        }

        return true;
    }
}