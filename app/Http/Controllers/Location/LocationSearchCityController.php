<?php

namespace App\Http\Controllers\Location;

use App\Http\Controllers\Controller;
use App\Models\CRM\Cidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LocationSearchCityController extends Controller
{
	public function __invoke(Request $request)
	{
		$cacheKey = "cities";

		if ($request->has('termo') && $request->input('termo') != '') {
			$cacheKey .= "_{$request->termo}";

			$locations = Cache::remember($cacheKey, 60, function() use($request) { 
				$query = Cidade::select(
					'cidades.nome as cidade_nome',
					'cidades.id as cidade_id',
				)
				->whereHas('imoveis', function($query) {
					$query
						->where('imovel_status_id', '=', 4)
						->whereIn('situacao_id', [51, 52])
						->whereNotNull('sitesync');
				})
				->limit(10);

				if ($request->has('termo')) {
					$query->where('cidades.nome', 'like', '%'.$request->termo.'%')
						->orderBy('cidades.nome');
				}

				if ($request->has('ids')) {
					$ids = explode(', ', $request->ids);
					$query->whereIn('cidades.id', $ids);
				}

				$query = $query->get()->map(function($location) {
					$location->cidade_slug = strtolower(str_replace(' ', '_', trim(removeAccents($location->cidade_nome))));
					$location->type = 'city';
					
					return $location;
				});

				return $query;
			});
		}

		return response()->json($locations ?? [], 200);
	}
}
