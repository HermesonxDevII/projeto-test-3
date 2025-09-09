<?php

namespace App\Http\Requests;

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
            'agency_id' => ['required', 'exists:agencies,id'],
            'name' => 'required',
            'email' => ['required', 'email'],
            'phone' => 'required',
            // 'terms' => ['required', 'accepted']
        ];
    }

    public function attributes()
    {
        return [
            'agency_id' => 'agência',
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'message' => 'mensagem',
            // 'terms' => 'termos'
        ];
    }
}
