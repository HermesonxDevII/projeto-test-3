<?php

namespace App\Http\Controllers\CMS\Property;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Services\PropertyService;

class PropertyDataController extends Controller
{
    private $imoveis_finalidades = [
        1 => 'Venda',
        2 => 'Locação',
        3 => 'Misto',
        4 => 'Permuta'
    ];

    public function __invoke(Request $request)
    {
        $properties = PropertyService::tableFilter($request);

        return DataTables::of($properties)
            ->editColumn('finalidade_id', function($property) {
                return $this->imoveis_finalidades[$property->finalidade_id];
            })
            ->editColumn('categoria_tipo_imovel', function($property) {
                return $property->categoria_tipo_imovel_nome;
            })
            ->addColumn('show_route', function($property) {
                return route('cms.properties.show', $property->id);
            })
            ->make(true);
    }
}
