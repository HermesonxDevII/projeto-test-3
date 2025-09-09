<?php

namespace App\Http\Controllers\CMS\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Agency;
use DataTables;

class AgencyDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {        
        return DataTables::of(Agency::all())
            ->addColumn('edit_route', function($agency) {
                return route('cms.agencies.edit', $agency->id);
            })
            ->addColumn('delete_route', function($agency) {
                return route('cms.agencies.destroy', $agency->id);
            })
            ->make(true);
    }
}
