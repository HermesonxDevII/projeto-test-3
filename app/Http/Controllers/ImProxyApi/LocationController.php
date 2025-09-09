<?php

namespace App\Http\Controllers\ImProxyApi;

use App\Services\ImproxyApiService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    protected $improxyApi;

    public function __construct(ImproxyApiService $improxyApi)
    {
        $this->improxyApi = $improxyApi;
    }

    public function getApiDistricts(int $countryId, Request $request): JsonResponse
    {
        $searchTerm = $request->input('termo');

        $cacheKey = 'districts.portugal.' . $countryId;
        $cacheDurationInMinutes = 60 * 24;

        $allDistricts = Cache::remember($cacheKey, $cacheDurationInMinutes, function () use ($countryId) {

            $requestPayload = [
                [
                    'TableName' => 'District',
                    'Parameters' => [
                        ['Name' => 'countryID', 'Value' => strval($countryId)]
                    ]
                ]
            ];

            $apiResponse = $this->improxyApi->getFormsData($requestPayload);

            $xmlObject = @simplexml_load_string($apiResponse);

            if ($xmlObject === false) {
                $json = json_encode($apiResponse);
                $responseArray = json_decode($json, true);
            } else {
                $json = json_encode($xmlObject);
                $responseArray = json_decode($json, true);
            }

            $districts = $responseArray['FormsFill']['FFDISTRICTS'] ?? [];


            if (empty($districts)) {
                return response()->json(['error' => 'Nenhum distrito encontrado no array de resposta.'], 404);
            }

            return array_is_list($districts) ? $districts : [$districts];
        });

        if ($searchTerm) {
            $filteredDistricts = array_filter($allDistricts, function ($district) use ($searchTerm) {
                return isset($district['DESCRIPTION']) && stripos($district['DESCRIPTION'], $searchTerm) !== false;
            });

            $districtsToReturn = array_values($filteredDistricts);
        } else {
            $districtsToReturn = $allDistricts;
        }

        return response()->json($districtsToReturn);
    }
}
