<?php

namespace App\Http\Controllers\User\Favorite\FavoriteFolder;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Favorite\FavoriteFolder\FavoriteFolderRequest;
use App\Models\CRM\SiteImovelFavoritoPasta;
use App\Services\PropertyService;

class FavoriteFolderController extends Controller
{
    public function store(FavoriteFolderRequest $request)
    {
        $requestData = $request->validated();
        $requestData['site_user_id'] = auth()->user()->id;

        $folder = SiteImovelFavoritoPasta::create($requestData);

        return response()->json([
            'message' => 'Pasta criada com sucesso!',
            'folder' => $folder,
            'folder_show_url' => route('user.favorite-folders.show', $folder->id),
            'folder_update_url' => route('user.favorite-folders.update', $folder->id),
            'folder_destroy_url' => route('user.favorite-folders.destroy', $folder->id)
        ]);
    }

    public function update(FavoriteFolderRequest $request, SiteImovelFavoritoPasta $siteImovelFavoritoPasta)
    {
        if (!PropertyService::folderBelongsToUser($siteImovelFavoritoPasta, auth()->user())) {
            abort(404);
        }

        $siteImovelFavoritoPasta->update($request->validated());

        return response()->json([
            'message' => 'Pasta atualizada com sucesso!',
            'folder' => $siteImovelFavoritoPasta,
            'folder_show_url' => route('user.favorite-folders.show', $siteImovelFavoritoPasta->id),
            'folder_update_url' => route('user.favorite-folders.update', $siteImovelFavoritoPasta->id),
            'folder_destroy_url' => route('user.favorite-folders.destroy', $siteImovelFavoritoPasta->id)
        ]);
    }

    public function show(SiteImovelFavoritoPasta $siteImovelFavoritoPasta)
    {
        if (!PropertyService::folderBelongsToUser($siteImovelFavoritoPasta, auth()->user())) {
            abort(404);
        }

        return view('user.favorites.folder.index', [
            'folder' => $siteImovelFavoritoPasta,
            'folders' => PropertyService::getUserFolders(auth()->user())
        ]);
    }

    public function destroy(SiteImovelFavoritoPasta $siteImovelFavoritoPasta)
    {
        if (!PropertyService::folderBelongsToUser($siteImovelFavoritoPasta, auth()->user())) {
            abort(404);
        }

        PropertyService::removePropertiesOfFolder(auth()->user(), $siteImovelFavoritoPasta);

        $siteImovelFavoritoPasta->delete();

        return response()->json([
            'message' => 'Pasta excluída com sucesso!',
            'folder' => $siteImovelFavoritoPasta,
            'redirect_url' => route('user.favorites.index')
        ]);
    }
}
