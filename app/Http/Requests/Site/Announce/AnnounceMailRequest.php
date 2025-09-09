<?php

namespace App\Http\Requests\Site\Announce;

use App\Rules\ReCAPTCHAv3;
use Illuminate\Foundation\Http\FormRequest;

class AnnounceMailRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required',
            'email' => ['required', 'email'],
            'phone' => 'required',
            'property.type_id' => ['required', 'exists:mysql_crm.categorias_tipo_imovel,id'],
            'property.qt_bedrooms' => ['required'],
            'property.city' => 'required',
            'property.district' => 'required',
            // 'terms' => ['required', 'accepted']
        ];

        if (config('recaptcha.v3.enabled')) {
            $rules['grecaptcha'] = ['required', new ReCAPTCHAv3];
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'address' => 'endereço',
            'property.type_id' => 'tipo do imóvel',
            'property.qt_bedrooms' => 'quartos', 
            'property.city' => 'cidade',
            'property.district' => 'bairro',
            'grecaptcha' => 'reCAPTCHA'
            // 'terms' => 'termos'
        ];
    }
}
