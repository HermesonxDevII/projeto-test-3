<?php

namespace App\Http\Controllers\User\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Profile\ProfileRequest;

class ProfileController extends Controller
{
    public function index()
    {
        return view('user.profile.index', [
            'user' => auth()->user(),
            'darkMenu' => true
        ]);
    }

    public function update(ProfileRequest $request)
    {
        $requestData = $request->validated();

        $user = auth()->user(); 

        $user->name = $requestData['name'];
        $user->email = $requestData['email'];

        if (!is_null($requestData['current_password'])) {
            $user->password = $requestData['new_password'];
        }

        $user->save();

        return redirect()
            ->back()
            ->with('success', 'Perfil atualizado com sucesso.');
    }
}
