<?php

namespace App\Http\Controllers\User\Favorite;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class FavoriteDataController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            return response()->json(PropertyService::getUserPanelFavoritePropertiesPaginated(
                auth()->user()
            ), 200);
        }
    }
}
