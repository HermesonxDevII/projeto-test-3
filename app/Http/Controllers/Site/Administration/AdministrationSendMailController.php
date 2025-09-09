<?php

namespace App\Http\Controllers\Site\Administration;

use App\Http\Controllers\Controller;
use App\Mail\Administration\SiteProposalMail;
use App\Http\Requests\Site\Administration\AdministrationMailRequest;
use Illuminate\Support\Facades\Mail;

class AdministrationSendMailController extends Controller
{
    public function __invoke(AdministrationMailRequest $request)
    {
        $requestData = $request->validated();

        Mail::to('administracao@mirantte.com.br')->queue(new SiteProposalMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone'],
            $requestData['address_street'],
            $requestData['address_number'],
            $requestData['address_district'],
            $requestData['address_city'],
            $requestData['description']
        ));

        return redirect(route('site.administration.index').'#offer-request-now')
            ->with('success', 'E-mail enviado com sucesso!');
    }
}
