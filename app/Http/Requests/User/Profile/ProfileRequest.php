<?php

namespace App\Http\Requests\User\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email,'.auth()->user()->id.',id'],
            'current_password' => ['nullable', 'current_password:web'],
            'new_password' => ['required_with:current_password', 'confirmed'],
        ];
    }

    public function messages()
    {
        return [
            'current_password.current_password' => 'A senha está incorreta.' ,
            'confirmed' => 'A confirmação da senha não confere.',
            'new_password.required_with' => 'O campo nova senha é obrigatório para atualizar a senha.'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'current_password' => 'senha atual',
            'new_password' => 'nova senha',
        ];
    }
}
