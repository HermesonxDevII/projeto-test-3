<?php

namespace App\Http\Controllers\Site\Agency;

use App\Http\Controllers\Controller;
use App\Models\Agency;

class AgencyController extends Controller
{
    public function show(Agency $agency)
    {
        return response()->json($agency->load('departments', 'schedules'), 200);
    }
}
