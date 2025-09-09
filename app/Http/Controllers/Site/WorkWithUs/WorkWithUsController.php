<?php

namespace App\Http\Controllers\Site\WorkWithUs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkWithUsController extends Controller
{
    public function index()
    {
        return view('site.work-with-us.index', [
            'darkMenu' => true
        ]);
    }
}
