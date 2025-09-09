<?php

namespace App\Services;

use App\Models\CRM\FacAtendimento;

class FacService
{
    public static function create($data)
    {
        return FacAtendimento::create([
            'tipo_midia_id' => $data['tipo_midia_id'] ?? 29,
            'midia_id' => $data['midia_id'] ?? 19,
            'imovel_id' => $data['imovel_id'],
            'nome' => $data['name'],
            'email' => $data['email'],
            'telefone' => $data['phone'],
            'obs' => $data['obs'],
            'fac_status_id' => 7,
            'user_id' => getCrmSiteUserId(),
            'corretor_id' => $data['corretor_id'],
            'finalidade_id' => $data['finalidade_id']
        ]);
    }

    public static function formatObservation(string $visitId, array $loftData)
    {
        $visitDate = date('d/m/Y', strtotime($loftData['datetime']));
        $streetName = $loftData['address']['streetName'];
        $streetNumber = $loftData['address']['streetNumber'];
        $complement = '';

        if ($loftData['address']['complement']) {
            $complement = " - {$loftData['address']['complement']}";
        }

        return "Solicitação enviada através do site da Loft (visitId: #{$visitId}), {$loftData['loftListingUrl']}, Data da visita: {$visitDate}, Endereço da visita: {$streetName}, {$streetNumber}{$complement}.";
    }
}
