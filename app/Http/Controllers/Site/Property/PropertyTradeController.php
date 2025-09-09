<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;

class PropertyTradeController extends Controller
{
    public function index()
    {
        $years = intval(date('Y')) - 1985;

        return view('site.property-exchangeable.index', [
            'agencies' => Agency::get(),
            'years' => $years
        ]);
    }
}
