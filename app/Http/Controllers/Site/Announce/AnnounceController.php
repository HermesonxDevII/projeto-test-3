<?php

namespace App\Http\Controllers\Site\Announce;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Services\PropertyService;

class AnnounceController extends Controller
{
    public function index()
    {
        return view('site.announce.index', [
            'darkMenu' => true,
            'propertyTypesOptions' => PropertyService::getPropertyTypes(),
            'testimonials' => Testimonial::where('display_on_announce_page', 1)->get()
        ]);
    }
}
