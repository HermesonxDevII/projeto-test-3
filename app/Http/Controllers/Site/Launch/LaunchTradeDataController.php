<?php

namespace App\Http\Controllers\Site\Launch;

use App\Http\Controllers\Controller;
use App\Services\LaunchService;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class LaunchTradeDataController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            $data = PropertyService::getSitePropertiesTradeListData($request);
            if (count($data) === 0) {
                return response()->json([], 200);
            }

            return response()->json($data, 200);
        }
    }
}
