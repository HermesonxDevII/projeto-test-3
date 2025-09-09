<?php

namespace App\Http\Controllers\User\Favorite;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;

class FavoriteController extends Controller
{
    public function index()
    {
        return view('user.favorites.index', [
            'darkMenu' => true,
            'folders' => PropertyService::getUserFolders(auth()->user())
        ]);
    }
}
