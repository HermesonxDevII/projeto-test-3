<?php

namespace App\Http\Controllers\GrupoZap;

use App\Http\Controllers\Controller;
use App\Services\LastroService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReceiveLeadController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $agencyId)
    {
        $SECRET_KEY = 'dml2YXJlYWw6MWQxZDYwYTRkNDljMTY0OTY0MzlkOWJhOTdiOTU2MDc=';

        $request_data = $request->all();
        try {
            $authorization = $request->header('Authorization');
            $base64 = explode(' ', $authorization);
            $_token = $base64[1];
            $request['request'] = json_encode(['_zapToken' => $_token, 'zapRequest' => $request_data]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => '403 Forbidden',
                'errors' => 'Token not provided'
            ], 403);
        }

        if ($_token) {
            if ($_token) {
                try {
                    $request['finalidade_id'] = NULL;
                    if (isset($request_data['transactionType'])) {
                        $request['finalidade_id'] = 2;
                        if ($request_data['transactionType'] == 'SELL' || $request_data['transactionType'] == 'SALE')
                            $request['finalidade_id'] = 1;
                    }
                    $request['lead_origin'] = $request_data['leadOrigin'];
                    $request['obs'] = $request_data['message'] ?? NULL;
                    $request['imovel_id'] = $request_data['clientListingId'];
                    $request['midia_id'] = 18;
                    $request['agency_id'] = $agencyId;
                    //1=venda
                    LastroService::sendLead($request, true);
                    return response()->json(['success' => true, 'message' => 'created'], 201);
                } catch (\Throwable $th) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Create error',
                        'errors' => $th->getMessage()
                    ], 404);
                }
            }
            return response()->json([
                'success' => false,
                'message' => '403 Forbidden',
                'errors' => 'Invalid token'
            ], 403);
        }

        return response()->json([
            'success' => false,
            'message' => '403 Forbidden',
            'errors' => 'Token not provided'
        ], 403);
    }
}
