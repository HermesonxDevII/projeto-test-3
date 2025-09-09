<?php

namespace App\Http\Controllers\Location;

use App\Http\Controllers\Controller;
use App\Models\CRM\Bairro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LocationSearchDistrictController extends Controller
{
	public function __invoke(Request $request)
	{
		$cacheKey = "districts";

		if (!$request->has('termo') || !$request->input('termo')) {
			$mostSearchedLocations = [
				[
					"id" => 11045,
					"bairro_nome" => "Santana",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Santana, São Paulo",
					"bairro_slug" => "santana",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
				[
					"id" => 63327,
					"bairro_nome" => "Serra Da Cantareira",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Serra Da Cantareira, São Paulo",
					"bairro_slug" => "serra_da_cantareira",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
				[
					"id" => 8028,
					"bairro_nome" => "Jardim São Paulo",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Jardim São Paulo, São Paulo",
					"bairro_slug" => "jardim_sao_paulo",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
				[
					"id" => 11363,
					"bairro_nome" => "Tucuruvi",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Tucuruvi, São Paulo",
					"bairro_slug" => "tucuruvi",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
				[
					"id" => 9300,
					"bairro_nome" => "Parada Inglesa",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Parada Inglesa, São Paulo",
					"bairro_slug" => "parada_inglesa",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
				[
					"id" => 493,
					"bairro_nome" => "Casa Verde",
					"cidade_id" => 4850,
					"cidade_nome" => "São Paulo",
					"bairro_e_cidade" => "Casa Verde, São Paulo",
					"bairro_slug" => "casa_verde",
					"cidade_slug" => "sao_paulo",
					"uf" => "SP",
					"type" => "district"
				],
			];

			return response()->json($mostSearchedLocations, 200);
		}

		$cacheKey .= "_{$request->termo}";

		$locations = Cache::remember($cacheKey, 60, function () use ($request) {
			$query = Bairro::select(
				'bairros.id',
				'bairros.nome as bairro_nome',
				'cidades.id as cidade_id',
				'cidades.nome as cidade_nome',
				DB::raw('CONCAT(bairros.nome, ", ", cidades.nome) as bairro_e_cidade')
			)
				->join('cidades', 'bairros.cidade_id', '=', 'cidades.id')
				->whereHas('imoveis', function ($query) {
					$query
						->where('imovel_status_id', '=', 4)
						->whereIn('situacao_id', [51, 52])
						->whereNotNull('sitesync');
				})
				->limit(10);

			if ($request->has('termo')) {
				$query->where(function ($query) use ($request) {
					$query
						->where('bairros.nome', 'like', '%' . $request->termo . '%')
						->orWhere('cidades.nome', 'like', '%' . $request->termo . '%')
						->orderBy('bairros.nome');
				});
			}

			if ($request->has('ids')) {
				$ids = explode(', ', $request->ids);
				$query->whereIn('bairros.id', $ids);
			}

			$idsToRemove = [
				8028,
				63632,
				// 65336,
			];

			$queryResult = $query->get()
				->filter(function ($location) use ($idsToRemove) {
					return !in_array($location->id, $idsToRemove);
				})
				->map(function ($location) {
					$location->bairro_slug = strtolower(str_replace(' ', '_', trim(removeAccents($location->bairro_nome))));
					$location->cidade_slug = strtolower(str_replace(' ', '_', trim(removeAccents($location->cidade_nome))));
					$location->type = 'district';

					return $location;
				})
				->values();

			return $queryResult;
		});

		return response()->json($locations, 200);
	}
}
