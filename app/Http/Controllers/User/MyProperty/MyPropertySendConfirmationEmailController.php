<?php

namespace App\Http\Controllers\User\MyProperty;

use App\Http\Controllers\Controller;
use App\Mail\MyProperty\MyPropertyConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;

class MyPropertySendConfirmationEmailController extends Controller
{
    public function __invoke()
    {
        $authUser = auth()->user();

        $confirmationUrl = URL::temporarySignedRoute(
            'user.my-properties.confirmation', now()->addMinutes(30), ['user' => $authUser->id]
        );

        Mail::to($authUser->email)->queue(
            new MyPropertyConfirmationMail($authUser->name, $confirmationUrl)
        );

        return response()->json([
            'message' => 'E-mail de confirmação enviado com sucesso!'
        ], 200);
    }
}
