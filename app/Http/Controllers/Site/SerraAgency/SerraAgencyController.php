<?php

namespace App\Http\Controllers\Site\SerraAgency;

use App\Models\CRM\Imovel;
use Illuminate\Http\Request;
use App\Services\PropertyService;
use App\Http\Controllers\Controller;

class SerraAgencyController extends Controller
{
    public function index()
    {
        return view('site.serra-agency.index');
    }

    public function data(Request $request)
    {
        $page = $request->input('page', 1);

        if ($request->ajax()) {
            $data = Imovel::select('id', 'endereco_bairro_id', 'endereco_cidade_id', 'dormitorios', 'wc', 'salas', 'vagas', 'area_util', 'valor_venda', 'valor_locacao', 'categoria_tipo_imovel', 'tipo_imovel_id', 'imoveis.finalidade_id', 'tourvirtual', 'NOME_METRO_1', 'NOME_ESCOLA_1', 'NOME_ONIBUS_1', 'SHOPPING_NOME1', 'NOME_CICLO_1', 'NOME_HOSPITAL_1', 'FEIRA_NOME_1', 'PARQUE_1', 'NOME_CLUBE_1', 'valor_promo')
                ->whereHas('bairro', function ($query) {
                    $query->where('id', 63327)
                        ->orWhere('id', 65071);
                })
                ->where('destaque', 1)
                ->with('cidade:id,nome', 'bairro:id,nome', 'categoriaTipoImovel:id,nome', 'imovelFotos')
                ->orderBy('updated_at', 'desc')
                ->paginate(8, ['*'], 'page', $page);

            $currentPage = $data->currentPage();

            $lastPage = $data->lastPage();

            $links = $data->links();

            $isAuthAndIsSiteUser = PropertyService::isAuthAndIsSiteUser();

            $data = $data->map(function ($imovel) use ($isAuthAndIsSiteUser) {
                return PropertyService::transformSiteCarouselPropertyData($imovel, 1, $isAuthAndIsSiteUser);
            });

            $data = [
                'data' => $data,
                'current_page' => $currentPage,
                'last_page' => $lastPage,
                'links' => $links,
            ];

            if (count($data) === 0) {
                return response()->json([], 404);
            }

            return response()->json($data, 200);
        }
    }
}
