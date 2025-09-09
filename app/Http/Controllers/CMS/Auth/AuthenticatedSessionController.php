<?php

namespace App\Http\Controllers\CMS\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\Auth\LoginRequest;
use App\Services\{AuthService, UserService};
use App\Models\User;
use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('cms.auth.login', [
            'status' => session('status')
        ]);
    }

    public function store(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !UserService::userRoleIs($user, 'cms')) {
            return back()->withInput()->with([
                'warning' => 'Usuário não encontrado!'
            ], 404);
        }

        AuthService::login($request);

        return redirect()->intended(route('cms.dashboard.index'));
    }

    public function destroy(Request $request)
    {
        AuthService::logout($request);

        return redirect()->route('cms.login.create');
    }
}
