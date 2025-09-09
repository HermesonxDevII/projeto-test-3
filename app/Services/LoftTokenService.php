<?php

namespace App\Services;

use App\Models\LoftToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class LoftTokenService
{

    public static function storeToken($environment){
        $auth = self::sendRequest($environment);
        $expires_at = self::getDateExpiration($auth['expiresIn']);
        $access_token = self::store_update($environment, $auth['accessToken'], $expires_at);
        return $access_token;
    }

    private function sendRequest($environment){
        if($environment=='homolog'){
            return Http::accept('application/json')
            ->post('https://integrations.stg.loft.technology/api/v1/authentication', [
                    'clientId'     => 'rtedEAC3fUenR3xXWBWQqn93HOGFCD4q',
                    'clientSecret' => 'wP0LyNruvCFTySwxRPqKCeQdZLn68t5G4bZSi7IypTmdlxv1KLcpO8Qe3A0kgZmw',
                    'brand'        => "LOFT"
                ]);
        }else{
            return Http::accept('application/json')
            ->post('https://integrations.loft.com.br/api/v1/authentication', [
                    'clientId'     => 'rtedEAC3fUenR3xXWBWQqn93HOGFCD4q',
                    'clientSecret' => 'wP0LyNruvCFTySwxRPqKCeQdZLn68t5G4bZSi7IypTmdlxv1KLcpO8Qe3A0kgZmw',
                    'brand'        => "LOFT"
                ]);
        }
    }

    private function getDateExpiration($expiresIn){
        //Um dia tem 86400 segundos ( 60 * 60 * 24 ).
        $dias = floor( $expiresIn / 86400 );
        $data = dateString();
        return date('Y-m-d', strtotime("+$dias days",strtotime($data)));
    }

    private function store_update($environment, $accessToken, $expires_at){
        $token = LoftToken::where('environment','=',$environment)->first();
        DB::beginTransaction();
        if(!empty($token)){
            $token->access_token = $accessToken;
            $token->expires_at = $expires_at;
            $token->update();
        }else{
            $token = LoftToken::create([
                'environment' => $environment,
                'access_token' => $accessToken,
                'expires_at' => $expires_at
            ]);
        }
        DB::commit();
        return $token->access_token;
    }
}
