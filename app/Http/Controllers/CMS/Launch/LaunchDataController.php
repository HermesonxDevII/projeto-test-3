<?php

namespace App\Http\Controllers\CMS\Launch;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Services\LaunchService;

class LaunchDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $properties = LaunchService::tableFilter($request);

        return DataTables::of($properties)
            ->editColumn('categoria_tipo_imovel', function($property) {
                return $property->categoria_tipo_imovel_nome;
            })
            ->make(true);
    }
}
