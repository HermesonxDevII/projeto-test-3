<?php

namespace App\Http\Controllers\CMS\SiteUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\CMS\SiteUserRequest;
use App\Models\User;

class SiteUserController extends Controller
{
    public function index()
    {
        return view('cms.site-users.index', [
            'darkMenu' => true,
        ]);
    }

    public function show(User $siteUser)
    {
        abort(404);
        
        return view('cms.site-users.show', [
            'darkMenu' => true,
            'user' => $siteUser,
        ]);
    }

    public function edit(User $siteUser)
    {
        return view('cms.site-users.edit', [
            'darkMenu' => true,
            'user' => $siteUser,
        ]);
    }

    public function update(User $siteUser, SiteUserRequest $request)
    {
		try {
			$siteUserRequest = $request->validated();

			$siteUser->name = $siteUserRequest['name'];
			$siteUser->email = $siteUserRequest['email'];

			if(isset($siteUserRequest['new_password'])) {
				$siteUser->password = $siteUserRequest['new_password'];
			}

			$siteUser->save();
			
		} catch (\Throwable $th) {
			return back()->with([
                'darkMenu' => true,
                'error' => 'Falha no servidor!'
            ])->withInput();
		}

		return redirect()->route('cms.site-users.index')->with([
            'darkMenu' => true,
            'success' => 'Usuário atualizado com sucesso!'
        ]);
    }

    public function destroy(User $site_user)
    {
		try {
			$site_user->delete();
		} catch (\Throwable $th) {
			return back()->with([
			'darkMenu' => true,
			'error' => 'Falha no servidor!'
			]);
		}

		return redirect()->route('cms.site-users.index')->with([
			'darkMenu' => true,
			'success' => 'Usuário apagado com sucesso!'
		]);
    }
}
