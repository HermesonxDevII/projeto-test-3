<?php

namespace App\Http\Controllers\ImProxyApi;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PortugalSendInterestController extends Controller
{
    public function __invoke(Request $request)
    {
        $requestData = $request->all();

        $mail = new \App\Mail\Portugal\PropertySendInterest(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone'],
            $requestData['page_url']
        );

        $mailsToSend = [
            'robson@mirantte.pt',
            'duque@mirantte.com.br',
            'alex@smartlead.com.br'
        ];

        foreach ($mailsToSend as $email) {
            Mail::to($email)->send($mail);
        }

        return redirect()->back()->with('success', 'Solicitação de interesse efetuada com sucesso. Aguarde o contato do corretor!');
    }
}
