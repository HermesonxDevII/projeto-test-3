<?php

namespace App\Http\Controllers\User\MyProperty;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\MyProperty\MyPropertyRequestChangeRequest;
use App\Mail\MyProperty\MyPropertyRequestChangeMail;
use App\Models\Agency;
use App\Models\CRM\Imovel;
use App\Services\PropertyService;
use Illuminate\Support\Facades\Mail;

class MyPropertyRequestChangeController extends Controller
{
    public function __invoke(MyPropertyRequestChangeRequest $request, Imovel $imovel)
    {
        $authUser = auth()->user();

        abort_if($authUser->email !== $imovel->proprietario_email, 404);
        
        $broker = PropertyService::getPropertyBroker($imovel);

        abort_if(!$broker, 404);

        $agency = Agency::where('agency_crm_id', $imovel->agencia_id)->first();

        abort_if(!$agency, 404);

        Mail::to([
            $broker->email,
            $agency->email
        ])->queue(
            new MyPropertyRequestChangeMail($imovel, $request->validated()['message'])
        );

        return response()->json([
            'message' => 'Solicitação enviada com sucesso!'
        ], 200);
    }
}
