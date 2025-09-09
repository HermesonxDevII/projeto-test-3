<?php

namespace App\Http\Requests\User\MyProperty;

use Illuminate\Foundation\Http\FormRequest;

class MyPropertyRequestChangeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'message' => ['required', 'max:3000']
        ];
    }
}
