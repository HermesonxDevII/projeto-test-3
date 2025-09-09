<?php

namespace App\Http\Controllers\ImProxyApi;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\PropertyService;
use App\Services\ImproxyApiService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class ImProxyApiPropertyController extends Controller
{
    protected $improxyApi;

    public function __construct(ImproxyApiService $improxyApi)
    {
        $this->improxyApi = $improxyApi;
    }

    public function index(Request $request)
    {
        $filters = $request->all();

        $propertyTypeOptions = [
            [
                'value' => '7246',
                'label' => 'Apartamento',
            ],
            [
                'value' => '7249',
                'label' => 'Comercial',
            ],
            [
                'value' => '7247',
                'label' => 'Casas',
            ],
            [
                'value' => '7250',
                'label' => 'Imóveis Rurais',
            ],
        ];

        $purposeOptions = [
            [
                'value' => '240',
                'label' => 'Comprar',
            ],
            [
                'value' => '241',
                'label' => 'Alugar',
            ]
        ];

        if (empty($filters['finalidade_id'])) {
            $filters['finalidade_id'] = '240';
        }

        $selectedLocations = '';
        if (!empty($filters['locations'])) {
            $selectedLocations = json_encode($filters['locations']);
        }

        return view('site.portugal.properties.index', [
            'pageTitle' => 'Imóveis em Portugal',
            'filters' => $filters,
            'propertyTypeOptions' => $propertyTypeOptions,
            'purposeOptions' => $purposeOptions,
            'selectedLocations' => $selectedLocations,
        ]);
    }

    public function getProperties(Request $request)
    {
        $filters = $request->all();

        $imoveisFormatados = [];
        $totalImoveis = 0;

        if (!empty($filters['codigo']) && is_numeric($filters['codigo'])) {

            $apiParams = [
                'propertyID' => $filters['codigo']
            ];

            $resultsFromApi = $this->improxyApi->getPropertyDetails($apiParams);

            if (isset($resultsFromApi['properties']) && !empty($resultsFromApi['properties'])) {
                $imovelOrigem = $resultsFromApi['properties'][0];
                $imoveisFormatados[] = $this->formatarImovel($imovelOrigem);
                $totalImoveis = 1;
            }
        } else {

            $pageNumber = !empty($filters['valor_min']) ? 1 : 5;

            $apiParams = [
                'currencyID' => '1',
                'pageNumber' => max($pageNumber, (int)$request->input('page', 1) - 1),
                'recordsPerPage' => (int)$request->input('limit', 10),
            ];

            if (!empty($filters['finalidade_id'])) {
                $apiParams['purposeID'] = [$filters['finalidade_id']];
            }
            if (!empty($filters['tipo_imovel_id'])) {
                $apiParams['typeID'] = [$filters['tipo_imovel_id']];
            }
            if (!empty($filters['location']) && is_array($filters['location'])) {
                $apiParams['locationID'] = array_column($filters['location'], 'value');
            }
            if (!empty($filters['valor_min'])) {
                $apiParams['priceMin'] = $filters['valor_min'];
            }
            if (!empty($filters['valor_max'])) {
                $apiParams['priceMax'] = $filters['valor_max'];
            }
            if (!empty($filters['area_min'])) {
                $apiParams['floorAreaMin'] = $filters['area_min'];
            }
            if (!empty($filters['area_max'])) {
                $apiParams['floorAreaMax'] = $filters['area_max'];
            }
            if (!empty($filters['dormitorios']) && is_array($filters['dormitorios'])) {
                $numericDormitorios = array_filter($filters['dormitorios'], 'is_numeric');
                if (!empty($numericDormitorios)) {
                    $apiParams['roomsMin'] = min($numericDormitorios);
                    if (!in_array('5', $filters['dormitorios'])) {
                        $apiParams['roomsMax'] = max($numericDormitorios);
                    }
                }
            }

            $sortBy = $request->input('sortby', 'mais_recentes');

            switch ($sortBy) {
                case 'mais_recentes':
                    $apiParams['orderBy'] = '0';
                    break;
                case 'b_preco':
                    $apiParams['orderBy'] = '3';
                    break;
                case 'a_preco':
                    $apiParams['orderBy'] = '4';
                    break;
                default:
                    $apiParams['orderBy'] = '0';
                    break;
            }
            $resultsFromApi = $this->improxyApi->searchProperties($apiParams);

            if (isset($resultsFromApi['properties']) && is_array($resultsFromApi['properties'])) {
                foreach ($resultsFromApi['properties'] as $imovelOrigem) {
                    $imoveisFormatados[] = $this->formatarImovel($imovelOrigem);
                }
            }

            $totalImoveis = $resultsFromApi['total'] ?? 0;
        }   

        return response()->json([
            'data'  => $imoveisFormatados,
            'total' => (int) $totalImoveis
        ]);
    }

    public function show($purpose, $id)
    {
        $apiParams = ['propertyID' => $id];
        $resultsFromApi = $this->improxyApi->getPropertyDetails($apiParams);

        if (empty($resultsFromApi['properties'])) {
            abort(404, 'Imóvel não encontrado.');
        }

        $imovelOrigem = $resultsFromApi['properties'][0];

        $property = $this->formatarImovel($imovelOrigem);

        $property['show_link'] = route('site.portugal.properties.show', ['id' => $property['id'], 'purpose' => $purpose]);

        $purpose_term = $purpose == '1515' ? 'para Repasse Comercial' : ($purpose == '240' ? 'a Venda' : 'para Aluguel');
        $pageTitle = sprintf(
            '%s %s - %s, %s, %s',
            $property['tipo_imovel_name'],
            $purpose_term,
            $property['estado'],
            $property['cidade'],
            $property['bairro']
        );

        $propertyAddress = sprintf('%s, %s', $property['cidade'], $property['bairro']);

        $propertyComercialType = ($property['tipo_imovel_id'] ?? 0) == 7249;
        $activePriceTab = ($property['valor_venda'] > 0) ? 'buy' : 'rent';
        $shouldDisplayFavoriteButton = false;
        $propertyFavorited = false;
        $promotion = false;
        $valorFormatado = '0,00';
        $propertyIsInHighDemand = false;
        $propertyRecentlyViewsCount = 0;
        $brokerId = null;
        $whatsapp = ['original' => 'SEU_NUMERO_AQUI', 'formatted' => 'Seu Número aqui'];
        $purpose = $purpose == '1515' ? 'Repasse Comercial' : ($purpose == '240' ? 'Venda' : 'Aluguel');

        return view('site.portugal.properties.show', [
            'darkMenu' => false,
            'property' => $property,
            'pageTitle' => $pageTitle,
            'propertyAddress' => $propertyAddress,
            'propertyComercialType' => $propertyComercialType,
            'activePriceTab' => $activePriceTab,
            'shouldDisplayFavoriteButton' => $shouldDisplayFavoriteButton,
            'propertyFavorited' => $propertyFavorited,
            'promotion' => $promotion,
            'valorFormatado' => $valorFormatado,
            'propertyIsInHighDemand' => $propertyIsInHighDemand,
            'propertyRecentlyViewsCount' => $propertyRecentlyViewsCount,
            'brokerId' => $brokerId,
            'whatsapp' => $whatsapp,
            'attributes' => [],
            'shouldDisplayTotalArea' => !empty($property['area_terreno']) || !empty($property['area_total']),
            'purpose' => $purpose,
        ]);
    }

    private function formatarImovel(array $imovelOrigem): array
    {
        $imovelFinal = [
            'id' => (int) ($imovelOrigem['PROPERTYID'] ?? 0),
            'dormitorios' => (int) ($imovelOrigem['BEDROOMS'] ?? 0),
            'wc' => (int) ($imovelOrigem['BATHROOMS'] ?? 0),
            'area_util' => (float) ($imovelOrigem['FLOORAREA'] ?? 0.0),
            'area_terreno' => (float) ($imovelOrigem['FLOORAREA'] ?? 0.0),
            'descricao_completa' => ($imovelOrigem['NOTE'] ?? '') . "\n\n" . ($imovelOrigem['DESCRIPTION'] ?? ''),
            'tipo_imovel_id' => (int) ($imovelOrigem['TYPEID'] ?? 0),
            'tipo_imovel_name' => ($imovelOrigem['TYPE'] ?? ''),
            'estado' => ($imovelOrigem['LOCATIONSECONDLEVEL'] ?? ''),
            'cidade' => ($imovelOrigem['LOCATIONTHIRDLEVEL'] ?? ''),
            'bairro' => ($imovelOrigem['LOCATIONFOURTHLEVEL'] ?? ''),
            'finalidade_id' => (int) ($imovelOrigem['PURPOSEID'] ?? 0),
        ];

        $purpose = $imovelOrigem['MAINPURPOSE'] ?? 'Venda';
        $price = (float) ($imovelOrigem['MAINPURPOSE_PRICE'] ?? 0.0);

        if ($purpose === 'Arrendamento') {
            $imovelFinal['valor_venda'] = 0.0;
            $imovelFinal['valor_locacao'] = $price > 0 ? number_format($price, 2, ',', '.') : 0.0;
        } else {
            $imovelFinal['valor_venda'] = $price > 0 ? number_format($price, 2, ',', '.') : 0.0;
            $imovelFinal['valor_locacao'] = 0.0;
        }

        $imovelFinal['valor_venda_ou_locacao'] = $price > 0 ? number_format($price, 2, ',', '.') : 0.0;

        if (!empty($imovelOrigem['INSERTDATE'])) {
            try {
                $createdAt = new \DateTime($imovelOrigem['INSERTDATE']);
                $imovelFinal['created_at'] = $createdAt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $imovelFinal['created_at'] = null;
            }
        }
        if (!empty($imovelOrigem['UPDATEDATE'])) {
            try {
                $updatedAt = new \DateTime($imovelOrigem['UPDATEDATE']);
                $imovelFinal['updated_at'] = $updatedAt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $imovelFinal['updated_at'] = null;
            }
        }

        $imovelFinal['endereco_bairro_id'] = null;
        $imovelFinal['endereco_cidade_id'] = null;

        $imovelFinal['ACEITA_PERMUTA'] = 0;
        $imovelFinal['salas'] = null;
        $imovelFinal['vagas'] = null;
        $imovelFinal['tourvirtual'] = "";
        $imovelFinal['proximities'] = [];

        $imovelFinal['valor_condominio'] = null;
        $imovelFinal['valor_iptu'] = null;
        $imovelFinal['valor_promo'] = null;

        $imovelFinal['aceita_permuta_manual'] = 0;
        $imovelFinal['hasFavorited'] = false;
        $imovelFinal['show_route'] = route('site.portugal.properties.show', ['id' => $imovelFinal['id'], 'purpose' => $imovelFinal['finalidade_id']]);

        $imovelFinal['imovel_fotos'] = [];
        $now = date('Y-m-d H:i:s');

        if (!empty($imovelOrigem['IMAGES']) && is_array($imovelOrigem['IMAGES'])) {
            foreach ($imovelOrigem['IMAGES'] as $fotoOrigem) {
                if (!empty($fotoOrigem['IMAGEURL'])) {
                    $imovelFinal['imovel_fotos'][] = [
                        'id'               => null,
                        'arquivo'          => $fotoOrigem['IMAGEURL'],
                        'indice'           => (int) ($fotoOrigem['IMAGEORDER'] ?? 0) + 1,
                        'descricao'        => null,
                        'created_at'       => $now,
                        'created_by'       => null,
                        'updated_at'       => $now,
                        'updated_by'       => null,
                        'imovel_id'        => (int) ($imovelOrigem['PROPERTYID'] ?? 0),
                        'aprovado_at'      => null,
                        'usuario_enviador' => null,
                        'usuario_aprovador' => null,
                        'loft'             => null,
                        'vista_url'        => null,
                        'deleted_at'       => null,
                    ];
                }
            }

            usort($imovelFinal['imovel_fotos'], function ($a, $b) {
                return $a['indice'] <=> $b['indice'];
            });
        }

        return $imovelFinal;
    }
}
