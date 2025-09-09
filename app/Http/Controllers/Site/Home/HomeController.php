<?php

namespace App\Http\Controllers\Site\Home;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\PropertyService;

class HomeController extends Controller
{
    public function index()
    {
        return view('site.home.index', [
            'propertyTypesOptions' => PropertyService::getPropertyTypes(),
            'testimonials' => Testimonial::where('display_on_home_page', 1)->get()
        ]);
    }
}
