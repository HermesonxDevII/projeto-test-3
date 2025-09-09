<?php

namespace App\Http\Controllers\Lastro;

use App\Http\Controllers\Controller;
use App\Models\IncomingLead;
use App\Models\LastroLead;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
use App\Models\CRM\Imovel;
use App\Models\LeadConvertedFac;
use App\Services\FacService;
use App\Services\PropertyService;
use App\Services\IncomingLeadChannelsService;
use App\Services\TalkLeadService;
use App\Services\VistaService;
use Illuminate\Support\Facades\Log;

class CrmLeadCreationController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $_token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpYXQiOjE2OTc2NDA0NjEsImV4cCI6MTY5NzY0NDA2MX0.quLda_mXefb_iYYKjarCHYET-ZdGEJ_7fOMriHRmMH0";

        if (request()->bearerToken()) {

            if (request()->bearerToken() == $_token) {

                $validator = Validator::make($request->all(), [
                    'id' => 'required|min:1|max:255',
                    'origin' => 'nullable|min:1|max:255',
                    'name' => 'nullable|min:1|max:255',
                    'email' => 'nullable|min:1|max:255',
                    'number' => 'min:9|max:15',
                    'link' => 'nullable|min:1|max:1000',
                    'portal_listing_id' => 'nullable|min:1|max:255',
                    'client_listing_id' => 'required|min:1|max:255',
                    'created_at' => 'nullable|min:1|max:255',
                    'conversation_summary' => 'nullable|min:1|max:2000',
                    'conversation_history' => 'nullable|min:1|max:255',
                    'transaction_type' => 'nullable|min:1|max:255'
                ]);

                if ($validator->fails()) {
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'message' => 'Validation error',
                        'errors' => $validator->errors()
                    ]));
                }

                //Log::info("CrmLeadCreationController::LeadConvertedFac: " . json_encode($request->all()));

                //dd($request->all());

                DB::beginTransaction();

                try {
                    $requestLead = $request->all();

                    $requestLead['created_at'] = date("Y-m-d H:i:s");

                    $requestLead['lastro_id'] = $request['id'];

                    $midiaId = 115; //Laís

                    $transactionType = 1;

                    if (isset($request['transaction_type'])) {
                        if ($request['transaction_type'] != "buy")
                            $transactionType = 2;
                    }

                    LastroLead::create($requestLead);

                    $property = Imovel::findOrFail($request['client_listing_id']);
                    $brokerId = '';
                    $broker = PropertyService::getPropertyBroker($property, $transactionType);

                    if (isset($broker->id))
                        $brokerId = $broker->id;

                    if (isset($request['email'])) {
                        $incomingLead = IncomingLead::where('email', $request['email'])->where('property_id', $request['client_listing_id'])->first();
                        if (isset($incomingLead->broker_id)) {
                            if ($incomingLead->broker_id != "")
                                $brokerId = $incomingLead->broker_id;
                            //if ($incomingLead->media_id) {
                            //$midiaId = $incomingLead->media_id;
                            // }
                        }
                    } elseif (isset($request['number'])) {
                        $phone = substr($request['number'], 2);

                        $incomingLead = IncomingLead::where('property_id', $request['client_listing_id'])
                            ->where(function ($q) use ($phone) { 
                                $q->whereRaw(
                                    "REPLACE(
                                        REPLACE(
                                            REPLACE(
                                                REPLACE(phone, '(', ''), ')', ''
                                            ), ' ', ''
                                        ), '-', ''
                                    ) = ?", 
                                    [$phone]
                                );
                            })
                            ->first();

                        if (isset($incomingLead->broker_id)) {
                            if ($incomingLead->broker_id != "")
                                $brokerId = $incomingLead->broker_id;
                        }
                    }

                    $leadConvertedToFac =
                        LeadConvertedFac::where('property_id', '=', $request['client_listing_id'])
                        ->where('email', '=', $request['email'])
                        ->first();

                    if (!isset($leadConvertedToFac)) {

                        $facCreated = FacService::create([
                            'imovel_id' => $request['client_listing_id'],
                            'midia_id' => $midiaId,
                            'finalidade_id' => $transactionType,
                            'corretor_id' => $brokerId,
                            'name' => $request['name'],
                            'email' => $request['email'],
                            'phone' => cleanMask($request['number'], ['(', ')', ' ', '-']),
                            'obs' => $request['conversation_summary']
                        ]);

                        if ($facCreated) {
                            $data['property_id'] = $request['client_listing_id'];
                            $data['broker_id'] = $brokerId;
                            $data['number'] = $request['number'];
                            $data['name'] = $request['name'];
                            $data['email'] = $request['email'];
                            $data['origin'] = 'lais';
                            $data['fac_id'] = $facCreated->id;
                            $data['obs'] = $request['conversation_summary'];
                            $data['midia_id'] = $midiaId;
                            LeadConvertedFac::create($data);
                            VistaService::createRealEstateBusinessByFac($facCreated);
                            // IncomingLeadChannelsService::sendWhatsAppMessageToBroker($data);
                            //TalkLeadService::sendWhatsAppMessageToManagerAndBroker($data);
                        }
                    }

                    DB::commit();
                } catch (\Throwable $th) {
                    DB::rollback();
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'message' => 'Create error',
                        'errors' => $th
                    ]));
                }

                return response()->json(['success' => true, 'message' => 'created'], 201);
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
