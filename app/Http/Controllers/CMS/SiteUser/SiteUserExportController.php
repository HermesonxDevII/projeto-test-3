<?php

namespace App\Http\Controllers\CMS\SiteUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Exports\SiteUsersExport;
use Maatwebsite\Excel\Facades\Excel;

class SiteUserExportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        return Excel::download(new SiteUsersExport, 'usuarios_site.xlsx');
    }
}
