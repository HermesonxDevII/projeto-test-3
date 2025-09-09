<?php

namespace App\Http\Controllers\CMS\Auth;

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
        return view('cms.auth.new-password', [
            'token' => $request->route('token')
        ]);
    }

    public function store(NewPasswordRequest $request)
    {
        $status = AuthService::resetPassword($request);

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('cms.login.create')->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
