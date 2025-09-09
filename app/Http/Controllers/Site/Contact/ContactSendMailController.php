<?php

namespace App\Http\Controllers\Site\Contact;

use App\Http\Controllers\Controller;
use App\Mail\Contact\SiteContactMail;
use App\Http\Requests\Site\Contact\ContactMailRequest;
use App\Models\Agency;
use Illuminate\Support\Facades\Mail;

class ContactSendMailController extends Controller
{
    public function __invoke(ContactMailRequest $request)
    {
        $requestData = $request->validated();

        $agency = Agency::findOrFail($requestData['agency_id']);

        Mail::to($agency->email)->queue(new SiteContactMail(
            $requestData['name'],
            $requestData['email'],
            $requestData['phone'],
            $requestData['subject'],
            $requestData['message']
        ));

        return redirect()
            ->route('site.contact.index')
            ->with('success', 'E-mail enviado com sucesso!');
    }
}
