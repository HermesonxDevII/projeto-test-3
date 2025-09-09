<?php

namespace App\Http\Requests\User\Property;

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
            'site_imovel_favorito_pasta_id' => ['required', 'exists:mysql_crm.site_imovel_favorito_pastas,id']
        ];
    }
}
