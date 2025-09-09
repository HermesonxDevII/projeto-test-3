<?php

namespace App\Http\Requests\Site\Privacy;

use Illuminate\Foundation\Http\FormRequest;

class PrivacyMailRequest extends FormRequest
{
    protected $redirect = '/trabalhe-conosco#offer-request-now';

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
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
        ];
    }

    public function messages()
    {
        return [
            'email.exists' => 'O e-mail informado não está cadastrado em nosso sistema.'
        ];
    }
}
