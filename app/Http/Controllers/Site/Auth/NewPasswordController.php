<?php

namespace App\Http\Controllers\Site\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CMS\Auth\NewPasswordRequest;
use App\Services\AuthService;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class NewPasswordController extends Controller
{
    public function create(Request $request)
    {
        return view('site.auth.new-password', [
            'darkMenu' => true,
            'token' => $request->route('token')
        ]);
    }

    public function store(NewPasswordRequest $request)
    {
        $status = AuthService::resetPassword($request);

        if ($status == Password::PASSWORD_RESET) {
            $request->session()->flash('open-login-modal', true);

            return redirect()->route('site.home.index')->with('login-modal-info', __($status));
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
