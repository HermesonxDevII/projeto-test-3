<?php

namespace App\Http\Controllers\CMS\Launch;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Launch;
use App\Models\CRM\Imovel;

class LaunchPropertyDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $imovel = Imovel::query()->where('id', $request['id'])->first();
        $bairro_nome =   $imovel->bairro()->first()->nome ?? 'NÃO INFORMADO';
        return ['imovel'=>$imovel, 'bairro_nome'=>$bairro_nome];
    }
}
