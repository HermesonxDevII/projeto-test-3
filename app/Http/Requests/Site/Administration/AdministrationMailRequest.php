<?php

namespace App\Http\Requests\Site\Administration;

use Illuminate\Foundation\Http\FormRequest;

class AdministrationMailRequest extends FormRequest
{
    protected $redirect = '/administracao#offer-request-now';

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'email' => ['required', 'email'],
            'phone' => 'required',
            'address_street' => 'required',
            'address_number' => ['required', 'numeric', 'integer'],
            'address_district' => 'required',
            'address_city' => 'required',
            'description' => ['required', 'string', 'max:1000'],
            // 'terms' => ['required', 'accepted']
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'address_street' => 'endereço',
            'address_number' => 'número',
            'address_district' => 'bairro',
            'address_city' => 'cidade',
            'description' => 'descrição',
            // 'terms' => 'termos'
        ];
    }
}
