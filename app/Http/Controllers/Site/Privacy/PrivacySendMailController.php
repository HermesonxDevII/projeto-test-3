<?php

namespace App\Http\Controllers\Site\Privacy;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\Privacy\PrivacyMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\Site\Privacy\PrivacyMailRequest;

class PrivacySendMailController extends Controller
{
    public function __invoke(PrivacyMailRequest $request)
    {
        $requestData = $request->validated();

        Mail::to('viniciustavolaro@gmail.com')->queue(new PrivacyMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone']
        ));

        Mail::to('alex@smartlead.com.br')->queue(new PrivacyMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone']
        ));

        Mail::to('marketing@mirantte.com.br')->queue(new PrivacyMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone']
        ));

        Mail::to('duque@mirantte.com.br')->queue(new PrivacyMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone']
        ));

        return response()->json([
            'success' => true,
        ]);
    }
}
