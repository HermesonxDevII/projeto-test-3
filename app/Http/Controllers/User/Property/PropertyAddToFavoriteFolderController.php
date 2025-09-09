<?php

namespace App\Http\Controllers\User\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Property\FavoriteFolderRequest;
use App\Models\CRM\{Imovel, SiteImovelFavorito, SiteImovelFavoritoPasta};
use App\Services\PropertyService;

class PropertyAddToFavoriteFolderController extends Controller
{
    public function __invoke(FavoriteFolderRequest $request, Imovel $imovel)
    {
        $authUser = auth()->user();

        $favoriteRegister = SiteImovelFavorito::where([
            'site_user_id' => $authUser->id,
            'imovel_id' => $imovel->id
        ]);

        if (!$favoriteRegister->exists()) {
            return response()->json([
                'message' => 'Este imóvel não está favoritado!'
            ], 403);
        }

        $folder = SiteImovelFavoritoPasta::query()
            ->where('id', $request->validated()['site_imovel_favorito_pasta_id'])
            ->first();

        if (!PropertyService::folderBelongsToUser($folder, $authUser)) {
            abort(404);
        }

        $favoriteRegister->update([
            'site_imovel_favorito_pasta_id' => $folder->id
        ]);

        return response()->json([
            'message' => 'Imóvel inserido na pasta com sucesso!',
            'imovel_id' => $imovel->id
        ], 200);
    }
}
