<?php

namespace App\Http\Controllers\Property;

use App\Http\Controllers\Controller;
use App\Models\CRM\{Imovel, SiteImovelFavorito};

class PropertyFavoriteController extends Controller
{
    public function store(Imovel $imovel)
    {
        $favoriteRegistry = SiteImovelFavorito::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);
        
        if ($favoriteRegistry->exists()) {
            return response()->json([
                'message' => 'O imóvel já está favoritado!'
            ], 403);
        }

        SiteImovelFavorito::create([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);

        return response()->json([
            'action' => 'added',
            'message' => 'Adicionado aos favoritos com sucesso!',
            'imovel_id' => $imovel->id
        ], 200);
    }

    public function destroy(Imovel $imovel)
    {
        $favoriteRegistry = SiteImovelFavorito::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);
        
        if (!$favoriteRegistry->exists()) {
            return response()->json([
                'message' => 'O imóvel não está na sua lista de favoritos!'
            ], 403);
        }

        $favoriteRegistry->delete();

        return response()->json([
            'action' => 'removed',
            'message' => 'Removido dos favoritos com sucesso!',
            'imovel_id' => $imovel->id
        ], 200);
    }
}
