<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\CRM\Imovel;
use Corcel\Model\Post;

class SlugServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Route::bind('property_slug', function ($id) {
            if (strpos($id, '-') >= 0) {
                $idExploded = explode('-', $id);
                $id = $idExploded[count($idExploded) - 1];
            }
            return Imovel::where('id', $id)->firstOrFail();
        });
    }
}
