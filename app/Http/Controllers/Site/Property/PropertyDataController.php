<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Models\CRM\ImovelMidia;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PropertyDataController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // $cacheKey = http_build_query($request->except('_', 'limit'));

            // $data = Cache::remember($cacheKey, 60, function() use($request) {
            //     return PropertyService::getSitePropertiesListData($request);
            // });

            if ($request->has('id')) {
                $imovelMidias = ImovelMidia::where('imovel_id', $request->id);

                if ($imovelMidias->exists() && !$imovelMidias->where('finalidade_id', $request->finalidade_id)->exists()) {
                    $finalityRoute = $request->finalidade_id == 2 ? 'buy' : 'rent';

                    $data = route("site.properties.index.{$finalityRoute}", ['id' => $request->id]);

                    return response()->json($data, 200);
                }
            }

            $data = PropertyService::getSitePropertiesListData($request);

            if (count($data) === 0) {
                return response()->json([], 404);
            }

            return response()->json($data, 200);
        }
    }
}
