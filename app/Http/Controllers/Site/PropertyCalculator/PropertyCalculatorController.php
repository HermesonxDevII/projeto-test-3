<?php

namespace App\Http\Controllers\Site\PropertyCalculator;

use App\Http\Controllers\Controller;

class PropertyCalculatorController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        return view('site.property-calculator.index', [
            'darkMenu' => true,
        ]);
    }
}
