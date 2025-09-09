<?php

namespace App\Http\Controllers\Site\Announce;

use App\Http\Controllers\Controller;
use App\Mail\Announce\SiteAnnounceMail;
use App\Http\Requests\Site\Announce\AnnounceMailRequest;
use App\Models\CRM\CategoriaTipoImovel;
use Illuminate\Support\Facades\Mail;

class AnnounceSendMailController extends Controller
{
    public function __invoke(AnnounceMailRequest $request)
    {
        try {
            $requestData = $request->validated();
            $propertyType = ucfirst(mb_strtolower(CategoriaTipoImovel::find($requestData['property']['type_id'])->nome));
    
            Mail::to('atendimento@mirantte.com.br')->queue(new SiteAnnounceMail(
                $requestData['name'],
                $requestData['email'],
                $requestData['phone'],
                $propertyType,
                $requestData['property']['qt_bedrooms'],
                $requestData['property']['city'],
                $requestData['property']['district'],
            ));            
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Erro no servidor!'
            ], 500);
        }

        return response()->json([
            'message' => 'E-mail enviado com sucesso!'
        ]);
    }
}
