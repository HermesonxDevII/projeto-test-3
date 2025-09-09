<?php

namespace App\Http\Requests\CMS;

use Illuminate\Foundation\Http\FormRequest;

class AgencyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'agency.name' => ['required', 'string'],
            'agency.agency_crm_id' => ['required', 'numeric'],
            'agency.address' => 'required',
            'agency.email' => ['required', 'email'],
            'agency.whatsapp' => 'required',
            'agency.photo' => 'image',
            'agency_departments.*.id' => ['nullable', 'numeric'],
            'agency_departments.*.name' => ['required', 'string'],
            'agency_departments.*.phone' => 'required',
            'agency_departments.*.email' => ['required', 'email'],
            'agency_schedules.*.id' => ['nullable', 'numeric'],
            'agency_schedules.*.days' => ['required', 'string'],
            'agency_schedules.*.opening' => 'nullable',
            'agency_schedules.*.closure' => 'nullable',
        ];
    }

    public function attributes()
    {
        return [
            'agency.name' => 'título',
            'agency.agency_crm_id' => 'ID da Agência no CRM',
            'agency.address' => 'endereço',
            'agency.email' => 'e-mail',
            'agency.whatsapp' => 'whatsapp',
            'agency.photo' => 'foto',
            'agency_departments.*.name' => 'departamento',
            'agency_departments.*.phone' => 'número',
            'agency_departments.*.email' => 'e-mail',
            'agency_schedules.*.days' => 'dia',
            'agency_schedules.*.opening' => 'abertura',
            'agency_schedules.*.closure' => 'fechamento',
        ];
    }
}
