<?php

namespace App\Http\Requests\CMS;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'testimonial' => 'required',
            'display_on_home_page' => 'boolean',
            'display_on_announce_page' => 'boolean'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nome',
            'testimonial' => 'depoimento',
            'display_on_home_page' => 'Exibir na Home',
            'display_on_announce_page' => 'Exibir em Anuncie'
        ];
    }
}
