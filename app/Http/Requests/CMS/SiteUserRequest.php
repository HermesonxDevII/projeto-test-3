<?php

namespace App\Http\Requests\CMS;

use Illuminate\Foundation\Http\FormRequest;

class SiteUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email'],
            'new_password' => ['required_with:new_password_confirmation', 'confirmed'],
            'new_password_confirmation' => ['required_with:new_password']
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'current_password' => 'senha atual',
            'new_password' => 'nova senha',
            'new_password_confirmation' => 'confirmar nova senha'
        ];
    }
}
