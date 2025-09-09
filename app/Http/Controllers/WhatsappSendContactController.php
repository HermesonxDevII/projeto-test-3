<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhatsappSendContactRequest;
use App\Models\Agency;
use App\Mail\WhatsappContactMail;
use Illuminate\Support\Facades\Mail;

class WhatsappSendContactController extends Controller
{
    public function __invoke(WhatsappSendContactRequest $request)
    {
        $requestData = $request->validated();

        $agency = Agency::findOrFail($requestData['agency_id']);

        Mail::to($agency->email)->queue(new WhatsappContactMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone']
        ));

        $agencyWhatsapp = cleanMask($agency->whatsapp, ['(', ')', '-', ' ']);

        return response()->json([
            'message' => 'Contato enviado com sucesso! O Capitão entrará em contato em 15 segundos via whatsapp.',
            'whatsapp_link' => 'https://api.whatsapp.com/send?phone=55' . $agencyWhatsapp
        ]);
    }
}
