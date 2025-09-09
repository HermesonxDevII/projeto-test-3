<?php

namespace App\Http\Requests\Site\WorkWithUs;

use Illuminate\Foundation\Http\FormRequest;

class WorkWithUsMailRequest extends FormRequest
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
            'message' => ['nullable', 'string', 'max:1000'],
            'resume' => ['required', 'max:10240', 'file', 'mimes:pdf,doc,docx']
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'message' => 'mensagem',
            'resume' => 'currículo',
        ];
    }
}
