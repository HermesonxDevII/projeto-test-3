<?php

namespace App\Http\Controllers\User\Trashed;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class TrashedDataController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            return response()->json(PropertyService::getUserPanelTrashedPropertiesPaginated(
                auth()->user()
            ), 200);
        }
    }
}
