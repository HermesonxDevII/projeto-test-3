<?php

namespace App\Http\Controllers\TalkLead;

use App\Http\Controllers\Controller;
use App\Services\TalkLeadService;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Validator;

class SendMessageToBrokerController extends Controller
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

                //dd($request);

                $validator = Validator::make($request->all(), [
                    'property_id' => 'required|min:1|max:255',
                    'name' => 'required|min:1|max:255',
                    'number' => 'required|min:1|max:255',
                    'email' => 'nullable|min:1|max:255',
                    'origin' => 'required|min:1|max:255',
                    'fac_id' => 'required|min:1|max:255',
                    'obs' => 'nullable|min:1|max:255'
                ]);

                if ($validator->fails()) {
                    throw new HttpResponseException(response()->json([
                        'success' => false,
                        'message' => 'Validation error',
                        'errors' => $validator->errors()
                    ]));
                }

                TalkLeadService::sendWhatsAppMessageToBroker($request);
            }
        }
    }
}
