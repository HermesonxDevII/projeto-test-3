<?php

namespace App\Http\Controllers\CMS\Property;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CRM\Imovel;

class PropertyHighlightController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Imovel $imovel, Request $request)
    {
        if ($request->ajax()) {
            $imovel->timestamps = false;
            $imovel->destaque = !$imovel->destaque;
            $imovel->save();

            return response()->json([
                'action' => 'altered',
                'message' => 'Alterado com sucesso!',
                'imovel_id' => $imovel->id
            ], 200);
        }
    }
}
