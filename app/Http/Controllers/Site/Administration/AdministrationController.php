<?php

namespace App\Http\Controllers\Site\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdministrationController extends Controller
{
    public function index()
    {
        return view('site.administration.index', [
            'darkMenu' => true
        ]);
    }
}
