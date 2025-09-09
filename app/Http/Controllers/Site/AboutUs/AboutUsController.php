<?php

namespace App\Http\Controllers\Site\AboutUs;

use App\Http\Controllers\Controller;
use App\Models\Agency;

class AboutUsController extends Controller
{
    public function index()
    {
        $years = intval(date('Y')) - 1985;

        return view('site.about-us.index', [
            'agencies' => Agency::get(),
            'years' => $years
        ]);
    }
}
