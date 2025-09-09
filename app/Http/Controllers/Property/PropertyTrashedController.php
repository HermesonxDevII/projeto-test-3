<?php

namespace App\Http\Controllers\Property;

use App\Http\Controllers\Controller;
use App\Models\CRM\{Imovel, SiteImovelDescartado};

class PropertyTrashedController extends Controller
{
    public function store(Imovel $imovel)
    {
        $trashRegistry = SiteImovelDescartado::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);
        
        if ($trashRegistry->exists()) {
            return response()->json([
                'message' => 'O imóvel já está descartado!'
            ], 403);
        }

        SiteImovelDescartado::create([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);

        return response()->json([
            'action' => 'added',
            'message' => 'Descartado com sucesso!',
            'imovel_id' => $imovel->id
        ], 200);
    }

    public function destroy(Imovel $imovel)
    {
        $trashRegistry = SiteImovelDescartado::where([
            'imovel_id' => $imovel->id,
            'site_user_id' => auth()->user()->id
        ]);
        
        if (!$trashRegistry->exists()) {
            return response()->json([
                'message' => 'O imóvel não está descartado!'
            ], 403);
        }

        $trashRegistry->delete();

        return response()->json([
            'action' => 'removed',
            'message' => 'Incluído com sucesso!',
            'imovel_id' => $imovel->id
        ], 200);
    }
}
