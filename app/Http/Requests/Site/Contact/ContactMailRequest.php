<?php

namespace App\Http\Requests\Site\Contact;

use Illuminate\Foundation\Http\FormRequest;

class ContactMailRequest extends FormRequest
{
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
            'subject' => [
                'required',
                'in:Compra,Venda,Locação,Outros'
            ],
            'agency_id' => ['required', 'exists:agencies,id'],
            'message' => ['required', 'string', 'max:1000'],
            // 'terms' => ['required', 'accepted']
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'subject' => 'assunto',
            'agency_id' => 'agência',
            'message' => 'mensagem',
            // 'terms' => 'termos'
        ];
    }
}
