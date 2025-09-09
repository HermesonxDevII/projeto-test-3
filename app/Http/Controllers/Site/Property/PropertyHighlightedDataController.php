<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PropertyHighlightedDataController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            // $cacheKey = 'highlighted_properties';

            // if ($request->has('district_or_city_id')) {
            //     $cacheKey .= "_{$request->district_or_city_id}";
            // }

            // $data = Cache::remember($cacheKey, 60, function() use($request) {
            //     return PropertyService::getHighlightedProperties($request);
            // });

            $data = PropertyService::getHighlightedProperties($request);

            if (count($data) === 0) {
                return response()->json([], 404);
            }

            return response()->json($data, 200);
        }
    }
}
