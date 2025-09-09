<?php

namespace App\Services;

use App\Models\CRM\Atributo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class FeatureService
{
    public static function getFeatures()
    {
        $cacheKey = 'features_options_list';

        $duration = now()->addHours(24);

        return Cache::remember($cacheKey, $duration, function () use ($cacheKey) {

            // Log::info('CACHE MISS - Função: getFeatures - Chave: ' . $cacheKey);

            return Atributo::select('id', 'nome')
                ->whereIn('id', [1, 8, 29, 16, 77, 80, 23, 14, 28, 15, 79, 76, 196])
                ->orderBy('nome')
                ->get();
        });
    }
}
