<?php

namespace App\Http\Requests\Site\Launch;

use Illuminate\Foundation\Http\FormRequest;

class LaunchSendInterestRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'corretor_id' => ['required'],
            'imovel_id' => ['required'],
            'name' => ['required', 'regex:/^([0-9\p{Latin}]+[\ -]?)+[a-zA-Z0-9]+$/u'],
            'email' => ['required', 'email'],
            'phone' => ['required','min:14'],
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nome',
            'email' => 'Email',
            'phone' => 'Telefone'
        ];
    }
}
