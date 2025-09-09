<?php

namespace App\Http\Requests\User\Favorite\FavoriteFolder;

use Illuminate\Foundation\Http\FormRequest;

class FavoriteFolderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nome' => ['required']
        ];
    }
}
