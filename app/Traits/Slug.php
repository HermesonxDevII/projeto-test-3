<?php

namespace App\Traits;

use App\Services\PropertyService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait Slug
{
    protected static function boot()
    {
        parent::boot();
    }

    public static function adjustShowURLSlug(
        Model $model,
        Request $request,
        string $info,
        string $idSource = 'id'
    ): bool {
        $urlExploded = explode('/', urldecode($request->getRequestUri()));
        $slugAndUuid = $urlExploded[count($urlExploded) - 1];
        $slug = strstr($slugAndUuid, '-'.$model->{$idSource}, 1);

        return $slug !== self::slugify($info);
    }

    static function slugify($text)
    {
        $text = removeAccents($text);

        $text = trim(strtolower($text), '-');

        return trim(preg_replace('#(\p{P}|\p{C}|\p{S}|\p{Z})+#u', '-', $text), '-');
    }

}