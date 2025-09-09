<?php

namespace App\Http\Controllers\Site\Newsletter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Newsletter\NewsletterEmailStoreRequest;
use App\Models\NewsletterEmail;

class NewsletterEmailController extends Controller
{
    public function store(NewsletterEmailStoreRequest $request)
    {
        try {
            NewsletterEmail::create([
                'email' => $request->email_newsletter
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro no servidor!',
            ], 500);
        }

        return response()->json([
            'message' => 'E-mail adicionado com sucesso!',
        ], 200);

        // $previousUrl = app('url')->previous();

        // return redirect($previousUrl.'#footer')->with(
        //     'newsletter_success',
        //     'E-mail cadastrado com sucesso!'
        // );
    }
}
