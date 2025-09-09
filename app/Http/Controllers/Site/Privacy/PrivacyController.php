<?php

namespace App\Http\Controllers\Site\Privacy;

use App\Http\Controllers\Controller;

class PrivacyController extends Controller
{
    public function index()
    {
        return view('site.privacy.index', [
            'darkMenu' => false
        ]);
    }
}
