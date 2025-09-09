<?php

namespace App\Http\Controllers\User\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CRM\SiteImovelAlerta;
use App\Services\PropertyService;

class DashboardController extends Controller
{
    public function index()
    {
        $alerts = SiteImovelAlerta::where('site_user_id', auth()->user()->id)->get();

        return view('user.dashboard.index', [
            'darkMenu' => true,
            'alerts' => $alerts,
            'userLastSixFavoriteProperties' => PropertyService::getUserPanelFavoritePropertiesWithLimit(
                auth()->user(), 6
            ),
        ]);
    }
}
