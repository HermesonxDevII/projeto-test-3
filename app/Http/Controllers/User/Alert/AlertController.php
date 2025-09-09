<?php

namespace App\Http\Controllers\User\Alert;

use App\Http\Controllers\Controller;
use App\Services\{AlertService, PropertyService, FeatureService};
use App\Http\Requests\User\Alert\AlertRequest;
use App\Models\CRM\SiteImovelAlerta;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    public function create()
    {
        return view('user.alerts.create', [
            'darkMenu' => true,
            'propertyTypesOptions' => PropertyService::getPropertyTypes(),
            'featuresOptions' => FeatureService::getFeatures(),
        ]);
    }

    public function store(AlertRequest $request)
    {
        DB::beginTransaction();
        try {
            AlertService::createAlert($request->all());

            DB::commit();

            return redirect()
                ->route('user.dashboard.index')
                ->with('success', 'Aviso criado com sucesso!');

        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Erro ao criar aviso!')
                ->withInput();
        }
    }

    public function edit(SiteImovelAlerta $siteImovelAlerta)
    {
        abort_if($siteImovelAlerta->site_user_id !== auth()->user()->id, 404);

        return view('user.alerts.edit', [
            'darkMenu' => true,
            'alert' => $siteImovelAlerta,
            'selectedLocations' => json_encode(AlertService::getSelectedLocationsForTokenfield($siteImovelAlerta)),
            'propertyTypesOptions' => PropertyService::getPropertyTypes(),
            'featuresOptions' => FeatureService::getFeatures(),
        ]);
    }

    public function update(SiteImovelAlerta $siteImovelAlerta, AlertRequest $request)
    {
        abort_if($siteImovelAlerta->site_user_id !== auth()->user()->id, 404);

        DB::beginTransaction();
        try {
            AlertService::updateAlert($siteImovelAlerta, $request->all());

            DB::commit();

            return redirect()
                ->route('user.dashboard.index')
                ->with('success', 'Aviso atualizado com sucesso!');

        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Erro ao criar aviso!')
                ->withInput();
        }
    }

    public function destroy(SiteImovelAlerta $siteImovelAlerta)
    {
        abort_if($siteImovelAlerta->site_user_id !== auth()->user()->id, 404);

        $siteImovelAlerta->delete();

        return redirect()
            ->back()
            ->with('success', 'Aviso deletado com sucesso!');
    }
}
