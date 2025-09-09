<?php

namespace App\Http\Controllers\Site\Contact;

use App\Http\Controllers\Controller;
use App\Models\Agency;

class ContactController extends Controller
{
    public function index($agency = null)
    {
        if ($agency == 'serra') {
            $agency = 'Agência Serra';
        }
        if ($agency == 'santana') {
            $agency = 'Agência Santana';
        }
        if ($agency == 'guarulhos') {
            $agency = 'Agência Guarulhos';
        }
        if ($agency == 'sao-bento') {
            $agency = 'Agência São Bento';
        }
        if ($agency == 'cantareira') {
            $agency = 'Agência Cantareira';
        }
        if ($agency == 'collection') {
            $agency = 'Agência Collection';
        }

        return view('site.contact.index', [
            'darkMenu' => true,
            'agenciesOptions' => Agency::select('id', 'name')->get(),
            'agencies' => Agency::get(),
            'selectedAgency' => $agency,
        ]);
    }
}
