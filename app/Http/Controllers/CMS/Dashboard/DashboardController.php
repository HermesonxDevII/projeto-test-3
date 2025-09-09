<?php

namespace App\Http\Controllers\CMS\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CRM\Imovel;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('cms.dashboard.index', [
            'darkMenu' => true,
            'usersCount' => User::where('role_id', config('constants.roles.site'))->count(),
            'propertiesCount' => Imovel::disponivelNoSite()->count()
        ]);
    }
}
