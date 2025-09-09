<?php

namespace App\Http\Controllers\Site\Contact;

use App\Http\Controllers\Controller;
use App\Models\Agency;

class ContactAgencyController extends Controller
{
    public function index()
    {
        return view('site.contact.agency-contact', [
            'darkMenu' => true,
            'agenciesOptions' => Agency::select('id', 'name')->get(),
            'agencies' => Agency::get()
        ]);
    }
}
