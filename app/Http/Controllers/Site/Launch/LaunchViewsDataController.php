<?php

namespace App\Http\Controllers\Site\Launch;

use App\Http\Controllers\Controller;
use App\Services\LaunchService;
use Illuminate\Http\Request;

class LaunchViewsDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            $data = LaunchService::getMostSeen($request->city);

            if (count($data) === 0) {
                return response()->json([], 404);
            }

            return response()->json($data, 200);
        }
    }
}
