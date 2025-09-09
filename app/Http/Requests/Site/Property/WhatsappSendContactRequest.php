<?php

namespace App\Http\Requests\Site\Property;

use Illuminate\Foundation\Http\FormRequest;

class WhatsappSendContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'finalidade_id' => ['required', 'in:1,2'],
            'corretor_id' => ['required', 'exists:mysql_crm.users,id'],
            'imovel_id' => ['required', 'exists:mysql_crm.imoveis,id'],
            'name' => ['required', 'regex:/^([0-9\p{Latin}]+[\ -]?)+[a-zA-Z0-9]+$/u'],
            'email' => ['required', 'email'],
            'phone' => 'required',
            // 'terms' => ['required', 'accepted']
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone'
        ];
    }
}
