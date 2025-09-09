<?php

namespace App\Http\Controllers\CMS\Property;

use App\Http\Controllers\Controller;
use App\Models\CRM\Imovel;
use Illuminate\Http\Request;

class PropertyPermutaController extends Controller
{
    public function __invoke(Imovel $imovel, Request $request)
    {
        if ($request->ajax()) {
            $imovel->ACEITA_PERMUTA = !$imovel->ACEITA_PERMUTA;
            $imovel->save();

            return response()->json([
                'action' => 'altered',
                'message' => "Alterado com sucesso!",
                'imovel_id' => $imovel->id
            ], 200);
        }
    }
}
