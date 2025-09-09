<?php

namespace App\Http\Controllers\Site\Auth;

use App\Http\Controllers\Controller;
use App\Services\{AuthService, UserService};
use App\Http\Requests\Site\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function store(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !UserService::userRoleIs($user, 'site')) {
            throw ValidationException::withMessages([
                'email' => 'Usuário não encontrado!',
            ]);
        }

        AuthService::login($request);

        return response()->json([
            'redirect_url' => route('user.dashboard.index')
        ], 200);
    }

    public function destroy(Request $request)
    {
        AuthService::logout($request);

        return redirect()->route('site.home.index');
    }
}
