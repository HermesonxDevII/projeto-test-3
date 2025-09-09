<?php

namespace App\Http\Controllers\Site\Property;

use App\Http\Controllers\Controller;
use App\Models\CRM\Imovel;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class PropertySimilarDataController extends Controller
{
    public function __invoke($propertyId, Request $request)
    {
        if ($request->ajax()) {
            $property = Imovel::findOrFail($propertyId);
            return response()->json(PropertyService::getSimilarProperties($property), 200);
        }
    }
}
