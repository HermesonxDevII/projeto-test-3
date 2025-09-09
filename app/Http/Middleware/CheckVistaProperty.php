<?php

namespace App\Http\Middleware;

use App\Models\CRM\Imovel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckVistaProperty
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $propertyId = $request->route('property_slug.id');
        
        $url = 'https://mirantte-rest.vistahost.com.br/imoveis/detalhes?key=47e1b185c1dcac940a209bea1802c57c&imovel=' . $propertyId . '&pesquisa={"fields":["Codigo"]}';
        
        $response = Http::withHeaders([
            'Accept' => 'application/json'
        ])->get($url);

        if ($response->json() == []) {
            $property = Imovel::findOrFail($propertyId);
            $property->sitesync = null;
            $property->save();
            
            return redirect('/');
        }


        return $next($request);
    }
}
