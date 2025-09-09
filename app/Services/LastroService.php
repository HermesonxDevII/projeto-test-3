<?php

namespace App\Services;

use App\Models\LastroLog;
use Illuminate\Support\Facades\Http;

class LastroService
{
    public static function sendLead($requestData, $sendLais = true, $homolog = false)
    {
        $ddd = "";
        $phone = "";

        //Requisicoes do Site
        if (isset($requestData['phone'])) {
            if ($requestData['phone'] != "") {
                $phone = cleanMask($requestData['phone'], ['(', ')', ' ', '-']);
                $ddd = substr($phone, 0, 2);
                $phone = substr($phone, 2);
            }
        }

        //Requisições do GrupoZap
        if (isset($requestData['phoneNumber'])) {
            if (isset($requestData['ddd']))
                $ddd = $requestData['ddd'];

            if (isset($requestData['phone']))
                $phone = $requestData['phone'];

            $requestData['phone'] = $requestData['phoneNumber'];
        }

        $transactionType = "buy";
        if (isset($requestData['finalidade_id']))
            $transactionType = ($requestData['finalidade_id'] == 1) ? "buy" : "rent";

        //Lais
        $dataSend = [
            'name'     => $requestData['name'],
            'ddd'     => $ddd,
            'phone'     => $phone,
            'email'     => $requestData['email'],
            'formText'     => $requestData['obs'],
            'clientListingId'     => $requestData['imovel_id'],
            'link'     => "https://mirantte.com.br/imoveis/" . $requestData['imovel_id'],
            'transactionType'     => $transactionType
        ];

        $numberLength = strlen($phone);

        if ($sendLais && $phone != "" &&  $numberLength >= 8) {
            $REAL_ESTATE_AGENCY_ID = "e86a4764-24b2-42db-a231-fa231f0aba7e";

            $token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDU2MDYwNjMsImlhdCI6MTY5NzgzMDA2MywiaXNzIjoiQ09SRSIsImp0aSI6IjEzMTZiMDU2LWNjZmQtNGJjZC1hOGQ3LTQ1NzRiMjA5YzY0MSIsInNjb3BlIjoidXNlciIsInN1YiI6IjdjMzQyZDhkLTEyNWQtNDRjNi05NWMyLTJjNmEyYzhiYzk3MyJ9.xANG0zs7bRMLRSsQOsrtRPc9D9AHRP0JfHt3vTxpKAY";

            $token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpYXQiOjE3MDU1MTM1NjUsImlzcyI6IkNPUkUiLCJqdGkiOiI4NmYxNWQzYS1lZTU5LTRlZTItYWUwMC02MzU2ODg3ZGFjMWYiLCJzY29wZSI6InVzZXIiLCJzdWIiOiI3YzM0MmQ4ZC0xMjVkLTQ0YzYtOTVjMi0yYzZhMmM4YmM5NzMifQ.bs6p5Nw7uZOy-4Ea5zsT_N6A2Dl8T3jSaMBk-4yCHRc";

            //Log Request
            $data['client_listing_id'] = $requestData['imovel_id'];
            $data['email'] = $requestData['email'];
            $data['number'] = $ddd . $phone;
            $data['request'] = json_encode($dataSend);

            try {
                if($homolog == true) {
                    $res = Http::accept('application/json')->post("https://sandbox.lastro.services/api/public/v1/leads/webhook/e86a4764-24b2-42db-a231-fa231f0aba7e", $dataSend);
                } else {
                    $res = Http::accept('application/json')->withHeaders([
                        'Authorization' => "Bearer $token"
                    ])->post("https://prod.lastro.services/api/v1/leads/webhook/$REAL_ESTATE_AGENCY_ID", $dataSend);
                }

                $statusCode = json_encode($res->status());

                //<> Of Success (2xx)
                if (substr($statusCode, 0, 1) != 2) {
                    $data['status'] = 'error';
                    $data['message_error'] = 'StatusCode: ' . $statusCode;
                }
            } catch (\Throwable $th) {
                $data['status'] = 'error';
                $data['message_error'] = $th->getMessage();
            }

            LastroLog::create($data);
        }

        //Store the lead locally
        IncomingLeadChannelsService::leadCreate($requestData);
    }
}
