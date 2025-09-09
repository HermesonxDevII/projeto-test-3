<?php

namespace App\Http\Controllers\User\MyProperty;

use App\Http\Controllers\Controller;
use App\Models\User;

class MyPropertyConfirmationController extends Controller
{
    public function __invoke(User $user)
    {
        $user->has_my_properties_permission = 1;
        $user->save();

        return redirect()
            ->route('user.my-properties.index')
            ->with('success', 'Confirmação realizada com sucesso!');
    }
}
