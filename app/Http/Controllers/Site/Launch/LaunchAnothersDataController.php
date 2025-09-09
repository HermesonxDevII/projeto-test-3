<?php

namespace App\Http\Controllers\Site\Launch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CRM\Imovel;
use App\Services\LaunchService;

class LaunchAnothersDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($propertyId, Request $request)
    {
        if ($request->ajax()) {
            $property = Imovel::findOrFail($propertyId);
            return response()->json(LaunchService::getAnotherLaunchs($property), 200);
        }
    }
}
