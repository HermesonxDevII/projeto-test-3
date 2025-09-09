<?php

namespace App\Http\Controllers\User\Favorite\FavoriteFolder;

use App\Http\Controllers\Controller;
use App\Models\CRM\SiteImovelFavoritoPasta;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class FavoriteFolderPropertyDataController extends Controller
{
    public function __invoke(Request $request, SiteImovelFavoritoPasta $siteImovelFavoritoPasta)
    {
        if ($request->ajax()) {
            return response()->json(PropertyService::getUserPanelFolderFavoritePropertiesPaginated(
                auth()->user(),
                $siteImovelFavoritoPasta
            ), 200);
        }
    }
}
