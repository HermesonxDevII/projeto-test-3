<?php

namespace App\Http\Requests\Site\Property;

use Illuminate\Foundation\Http\FormRequest;

class RequestVisitRequest extends FormRequest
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
            'date' => 'required',
            'hour' => 'required',
            'name' => ['required', 'regex:/^([0-9\p{Latin}]+[\ -]?)+[a-zA-Z0-9]+$/u'],
            'email' => ['required', 'email'],
            'phone' => 'required',
            // 'terms' => ['required', 'accepted']
        ];
    }

    public function attributes()
    {
        return [
            'date' => 'data',
            'hour' => 'hora',
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            // 'terms' => 'termos'
        ];
    }
}
