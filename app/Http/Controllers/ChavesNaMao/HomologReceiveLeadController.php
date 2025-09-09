<?php

namespace App\Http\Controllers\ChavesNaMao;

use App\Models\LastroLog;
use Illuminate\Http\Request;
use App\Services\LastroService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class HomologReceiveLeadController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $agencyId)
    {
        $_token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6IjkiLCJ1c2VybmFtZSI6ImNubSIsImVuZHBvaW50IjoiL2ludGVncmF0aW9ucy9jbm0vbGVhZC1ob21vbG9nL3thZ2VuY3lfaWR9IiwiZW52aXJvbm1lbnQiOiJob21vbG9nIn0.DKCqtcYgb3v-FwGxkuDo5yeMp_-aT-ZHsdAuA-N1ba8';

        if (request()->bearerToken()) {

            if (request()->bearerToken() == $_token) {

                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer',
                    'link' => 'required|string',
                    'name' => 'required|string',
                    'email' => 'required|string|email',
                    'number' => 'required|string',
                    'origin' => 'required|string',
                    'transaction_type' => 'required|string|in:buy,rent',
                    'client_listing_id' => 'required|integer',
                ]);

                if ($validator->fails()) {
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'message' => 'Validation error',
                        'errors' => $validator->errors()
                    ], 400));
                }

                try {
                    $request_data = $request->all();

                    $data = [];
                    $data['id'] = $request_data['id'];
                    $data['link'] = $request_data['link'];
                    $data['name'] = $request_data['name'];
                    $data['email'] = $request_data['email'];
                    $data['phone'] = $request_data['number'];
                    $data['finalidade_id'] = $request_data['transaction_type'] == 'buy' ? 1 : 2;
                    $data['lead_origin'] = 'cnm';
                    $data['obs'] = "-";
                    $data['imovel_id'] = strval($request_data['client_listing_id']);
                    $data['midia_id'] = 105;
                    $data['agency_id'] = $agencyId;

                    LastroService::sendLead($data, true, true);

                    return response()->json(['success' => true, 'message' => 'created'], 201);
                } catch (\Throwable $th) {
                    DB::rollBack();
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
