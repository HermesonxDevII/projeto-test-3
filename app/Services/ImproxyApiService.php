<?php

namespace App\Services;

use SoapClient;
use SoapFault;
use stdClass;

class ImproxyApiService
{
    protected $commonParameters;
    protected $endpoints = [
        'forms' => 'http://wcf.improxy.pt/ImproxyAPI/Forms.svc?wsdl',
        'properties' => 'http://wcf.improxy.pt/ImproxyAPI/Properties.svc?wsdl',
        'subsidiaries' => 'http://wcf.improxy.pt/ImproxyAPI/Subsidiaries.svc?wsdl',
        'agents' => 'http://wcf.improxy.pt/ImproxyAPI/Agents.svc?wsdl',
        'rgpd' => 'http://wcf.improxy.pt/ImproxyAPI/RGPD.svc?wsdl',
    ];

    /**
     * Construtor da classe de serviço.
     * Define os parâmetros comuns para todas as requisições.
     */
    public function __construct()
    {
        $this->commonParameters = [
            ['Name' => 'portalGuid', 'Value' => env('IMPROXY_API_KEY')], // <-- SUBSTITUIR!
            ['Name' => 'culture', 'Value' => 'pt-PT'],
            ['Name' => 'normalizeoutput', 'Value' => 'true'],
        ];
    }

    /**
     * Cria um cliente SOAP para um endpoint específico.
     * @param string $endpointKey Chave do endpoint (ex: 'properties').
     * @return SoapClient|null
     */
    private function getClient(string $endpointKey): ?SoapClient
    {
        if (!isset($this->endpoints[$endpointKey])) {
            return null;
        }

        try {
            $options = [
                'trace' => 1,
                'exceptions' => true,
                'connection_timeout' => 120, // 2 minutos
                'keep_alive' => true,
                'cache_wsdl' => \WSDL_CACHE_BOTH,
            ];

            return new SoapClient($this->endpoints[$endpointKey], $options);
        } catch (SoapFault $e) {
            report($e);
            return null;
        }
    }

    /**
     * Executa uma chamada a um método SOAP.
     * @param string $endpointKey
     * @param string $method
     * @param array $params
     * @return stdClass|null
     */
    private function call(string $endpointKey, string $method, array $params): ?stdClass
    {
        $client = $this->getClient($endpointKey);
        if (!$client) {
            return null;
        }

        try {
            $response = $client->__soapCall($method, $params);
            return $response;
        } catch (SoapFault $e) {
            dd($e);

            report($e);
            return null;
        }
    }

    /**
     * Transforma um array associativo em um array de objetos MethodParameter.
     * @param array $paramsArray
     * @return array
     */
    private function buildParameters(array $paramsArray): array
    {
        $methodParameters = [];
        foreach ($paramsArray as $name => $value) {
            if (is_array($value)) {
                foreach ($value as $val) {
                    $methodParameters[] = ['Name' => $name, 'Value' => strval($val)];
                }
            } else {
                $methodParameters[] = ['Name' => $name, 'Value' => strval($value)];
            }
        }
        return $methodParameters;
    }

    /**
     * Busca dados para preencher formulários (dropdowns). 
     * @param array $requests - Array de tabelas a serem pedidas.
     * Ex: [['TableName' => 'PropertyPurpose']]
     * @return stdClass|null
     */
    public function getFormsData(array $requests)
    {
        $params = [
            'commonParameters' => $this->commonParameters,
            'requests' => $requests
        ];

        $response = $this->call('forms', '_FormsFill', [$params]);

        return $response->_FormsFillResult->any ?? null;
    }

    /**
     * Realiza a busca de imóveis e retorna os dados já formatados.
     * @param array $searchParams - Parâmetros da busca.
     * @return array|null
     */
    public function searchProperties(array $searchParams = []): ?array
    {
        $allParams = array_merge($this->commonParameters, $this->buildParameters($searchParams));

        $params = [
            'parameters' => $allParams
        ];

        $response = $this->call('properties', '_PropertiesSearch', [$params]);

        $xmlResponse = $response->_PropertiesSearchResult->any ?? null;

        if (!$xmlResponse) {
            return null;
        }

        return $this->formatApiResponse($xmlResponse);
    }

    /**
     * Busca os detalhes de um único imóvel. 
     * @param int $propertyId
     * @return stdClass|null
     */
    public function getPropertyDetails(array $propertyId)
    {
        $specificParams = $this->buildParameters(['propertyID' => $propertyId]);
        $allParams = array_merge($this->commonParameters, $specificParams);

        $params = [
            'parameters' => $allParams
        ];

        $response = $this->call('properties', '_PropertyDetails', [$params]);

        $xmlResponse = $response->_PropertyDetailsResult->any ?? null;
        if (!$xmlResponse) {
            return null;
        }

        return $this->formatApiResponse($xmlResponse);
    }

    /**
     * Formata o XML de resposta da API, detectando se é uma busca ou detalhes.
     * @param string $xmlString
     * @return array
     */
    private function formatApiResponse(string $xmlString): array
    {
        $json = json_encode(simplexml_load_string($xmlString));
        $data = json_decode($json, true);
        $document = $data['DocumentElement'] ?? [];

        $formattedProperties = [];
        $total = 0;
        $search_id = null;

        if (isset($document['PROPERTY'])) {

            $property = $document['PROPERTY'];
            $propertyId = $property['PROPERTYID'] ?? null;
            $total = $propertyId ? 1 : 0;

            $imagesSource = $document['PROPERTYIMAGES'] ?? [];
            $rawImages = empty($imagesSource) ? [] : (isset($imagesSource['ID']) ? [$imagesSource] : $imagesSource);

            $formattedImages = [];
            foreach ($rawImages as $rawImage) {
                $formattedImages[] = [
                    'PROPERTYID' => $propertyId,
                    'IMAGEORDER' => $rawImage['ORDER'] ?? null,
                    'IMAGEURL'   => $rawImage['IMAGE'] ?? null,
                ];
            }
            $property['IMAGES'] = $formattedImages;

            $videosSource = $document['PROPERTYVIDEOS'] ?? [];
            $property['VIDEOS'] = empty($videosSource) ? [] : (isset($videosSource['ID']) ? [$videosSource] : $videosSource);

            $formattedProperties[] = $property;
        } elseif (isset($document['PROPERTIES'])) {

            $propertiesSource = $document['PROPERTIES'] ?? [];
            $properties = empty($propertiesSource) ? [] : (isset($propertiesSource['PROPERTYID']) ? [$propertiesSource] : $propertiesSource);

            $imagesSource = $document['PROPERTYIMAGES'] ?? [];
            $images = empty($imagesSource) ? [] : (isset($imagesSource['PROPERTYID']) ? [$imagesSource] : $imagesSource);

            $imagesByPropertyId = [];
            foreach ($images as $image) {
                if (isset($image['PROPERTYID'])) {
                    $imagesByPropertyId[$image['PROPERTYID']][] = $image;
                }
            }

            foreach ($properties as $property) {
                if (isset($property['PROPERTYID'])) {
                    $propertyId = $property['PROPERTYID'];
                    $property['IMAGES'] = $imagesByPropertyId[$propertyId] ?? [];
                    $formattedProperties[] = $property;
                }
            }

            $counters = $document['PROPERTYCOUNTERS'] ?? [];
            $total = (int)($counters['PROPERTYCOUNT'] ?? 0);
            $search_id = $counters['SEARCHID'] ?? null;
        }

        return [
            'total'      => $total,
            'properties' => $formattedProperties,
            'search_id'  => $search_id,
        ];
    }

    /**
     * Realiza a busca de agências. 
     * @param array $searchParams - Parâmetros da busca.
     * @return stdClass|null
     */
    public function searchAgencies(array $searchParams = [])
    {
        $allParams = array_merge($this->commonParameters, $this->buildParameters($searchParams));

        $params = [
            'parameters' => $allParams
        ];

        $response = $this->call('subsidiaries', '_SubsidiariesList', [$params]);

        return $response->_SubsidiariesListResult->any ?? null;
    }

    /**
     * Busca os tipos de imóvel e retorna um array formatado.
     * @return array|null
     */
    public function getPropertyTypes(): ?array
    {
        $requestPayload = [
            [
                'TableName' => 'PropertyType',
                'Parameters' => [
                    ['Name' => 'parentTypeID', 'Value' => '']
                ]
            ]
        ];

        $xmlResponse = $this->getFormsData($requestPayload);

        if (!$xmlResponse) {
            return null;
        }

        $json = json_encode(simplexml_load_string($xmlResponse));
        $data = json_decode($json, true);

        $propertyTypes = $data['FormsFill']['FFPROPERTIESTYPES'] ?? null;

        if (isset($propertyTypes) && !empty($propertyTypes)) {
            if (isset($propertyTypes['ID'])) {
                return [$propertyTypes];
            } else {
                return $propertyTypes;
            }
        }

        return null;
    }
}
