<?php

namespace App\Services;

use App\Models\CRM\SiteImovelAlerta;

class AlertService
{
    public static function createAlert($requestData)
    {
        $requestData = Self::prepareAlertRequestData($requestData);

        $alert = SiteImovelAlerta::create($requestData);

        if (isset($requestData['atributos'])) {
            $alert->atributos()->sync($requestData['atributos']);
        }

        if (isset($requestData['localidades'])) {
            Self::syncLocations($alert, $requestData['localidades']);
        }

        return $alert;
    }

    public static function updateAlert(SiteImovelAlerta $alert, $requestData)
    {
        $requestData = Self::prepareAlertRequestData($requestData);

        $alert->update($requestData);

        if (isset($requestData['atributos'])) {
            $alert->atributos()->sync($requestData['atributos']);
        } else {
            $alert->atributos()->detach();
        }

        if (isset($requestData['localidades'])) {
            Self::syncLocations($alert, $requestData['localidades']);
        }
    }

    public static function syncLocations(SiteImovelAlerta $alert, $locationsData)
    {
        $districtsIds = [];
        $citiesIds = [];

        $locations = explode(',', $locationsData);

        foreach ($locations as $location) {
            $locationParts = explode('_', $location);

            $locationType = $locationParts[0];
            $locationId = $locationParts[1];

            if ($locationType === 'city') {
                $citiesIds[] = $locationId;
            }

            if ($locationType === 'district') {
                $districtsIds[] = $locationId;
            }
        }

        $alert->cidades()->sync($citiesIds);
        $alert->bairros()->sync($districtsIds);
    }

    public static function getSelectedLocationsForTokenfield(SiteImovelAlerta $alert)
    {
        $selectedLocations = [];

        foreach ($alert->cidades as $city) {
            $selectedLocations[] = [
                'value' => $city->id,
                'label' => $city->nome,
                'type' => 'city'
            ];
        }

        foreach ($alert->bairros as $district) {
            $selectedLocations[] = [
                'value' => $district->id,
                'label' => $district->cidade->nome . ', ' . $district->nome,
                'type' => 'district'
            ];
        }

        return $selectedLocations;
    }

    private static function prepareAlertRequestData($requestData)
    {
        $requestData['site_user_id'] = auth()->user()->id;
        $requestData['proximidades'] = isset($requestData['proximidades'])
            ? implode(',', $requestData['proximidades'])
            : '';

        if (!isset($requestData['incluir_iptu_e_cond'])) {
            $requestData['incluir_iptu_e_cond'] = 0;
        }

        if (!isset($requestData['tourvirtual'])) {
            $requestData['tourvirtual'] = 0;
        }

        if (!isset($requestData['aceita_permuta'])) {
            $requestData['aceita_permuta'] = 0;
        }

        return $requestData;
    }
}