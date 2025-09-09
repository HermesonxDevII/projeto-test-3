<?php

namespace App\Http\Controllers\Site\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request)
    {
        $requestData = $request->validated();
        $requestData['role_id'] = config('constants.roles.site');

        $user = User::create($requestData);

        Auth::login($user);

        return response()->json([
           'redirect_url' => route('user.dashboard.index')
        ], 200);
    }
}
