<?php

namespace App\Http\Controllers\User\Favorite\FavoriteFolder;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use Illuminate\Http\Request;

class FavoriteFolderDataController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->ajax()) {
            $folders = PropertyService::getUserFolders(auth()->user())->map(function($folder) {
                $folder->show_url = route('user.favorite-folders.show', $folder->id);
                $folder->update_url = route('user.favorite-folders.update', $folder->id);
                $folder->destroy_url = route('user.favorite-folders.destroy', $folder->id);

                return $folder;
            });

            return response()->json($folders, 200);
        }
    }
}
