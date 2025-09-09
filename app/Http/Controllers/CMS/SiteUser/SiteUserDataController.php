<?php

namespace App\Http\Controllers\CMS\SiteUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;

use App\Models\User;
use App\Services\UserService;

class SiteUserDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $siteUsers = UserService::searchSiteUsers($request);
        
        return DataTables::of($siteUsers)
          ->editColumn('created_at', function($siteUser) {
            return date('d/m/Y', strtotime($siteUser->created_at));
          })
          ->addColumn('show_route', function($siteUser) {
            return route('cms.site-users.show', $siteUser->id);
          })
          ->addColumn('edit_route', function($siteUser) {
            return route('cms.site-users.edit', $siteUser->id);
          })
          ->addColumn('delete_route', function($siteUser) {
            return route('cms.site-users.destroy', $siteUser->id);
          })
          ->make(true);
    }
}
