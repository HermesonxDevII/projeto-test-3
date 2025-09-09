<?php

namespace App\Http\Controllers\Site\WorkWithUs;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\WorkWithUs\WorkWithUsMail;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Site\WorkWithUs\WorkWithUsMailRequest;

class WorkWithUsSendMailController extends Controller
{
    public function __invoke(WorkWithUsMailRequest $request)
    {
        $requestData = $request->validated();

        $resumePath = $request->file('resume')->store('public/resumes');

        Mail::to('administracao@mirantte.com.br')->queue(new WorkWithUsMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone'],
            $requestData['message'],
            $resumePath
        ));

        Storage::delete($resumePath);

        return redirect(route('site.work-with-us.index').'#offer-request-now')
            ->with('success', 'E-mail enviado com sucesso!');
    }
}
