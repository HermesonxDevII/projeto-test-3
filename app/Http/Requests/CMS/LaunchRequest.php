<?php

namespace App\Http\Requests\CMS;

use Illuminate\Foundation\Http\FormRequest;

class LaunchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'launch.property_crm_id' => ['required','numeric'],
            'launch.name' => ['string', 'nullable'],
            'launch.title' => 'required',
            'launch.top_image' => ['required'],
        ];
    }

    public function attributes()
    {
        return [
            'launch.property_crm_id' => 'ID do CMR',
            'launch.name' => 'Nome do imóvel',
            'launch.title' => 'Título do imóvel',
            'launch.top_image' => 'Imagem Topo',
        ];
    }
}
