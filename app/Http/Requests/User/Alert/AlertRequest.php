<?php

namespace App\Http\Requests\User\Alert;

use App\Models\CRM\Bairro;
use App\Models\CRM\Cidade;
use Illuminate\Foundation\Http\FormRequest;

class AlertRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'finalidade_id' => ['required', 'in:1,2'],
            'categoria_tipo_imovel_id' => ['required', 'exists:mysql_crm.categorias_tipo_imovel,id'],
            'localidades' => [
                'required',
                function ($attribute, $value, $fail) {
                    $this->validLocations($attribute, $value, $fail);
                }
            ],
            'precomin' => ['nullable', 'required_with:incluir_iptu_e_cond', 'numeric'],
            'precomax' => ['nullable', 'required_with:incluir_iptu_e_cond', 'numeric'],
            'incluir_iptu_e_cond' => 'boolean',
            'aceita_permuta' => 'boolean',
            'tourvirtual' => 'boolean',
            'vagas' => ['nullable', 'numeric', 'integer'],
            'dormitorios' => ['nullable', 'numeric', 'integer'],
            'wc' => ['nullable', 'numeric', 'integer'],
            'areamin' => ['nullable', 'numeric'],
            'areamax' => ['nullable', 'numeric'],
            'atributos' => ['nullable', 'array', 'exists:mysql_crm.atributos,id'],
            'proximidades' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $this->validProximities($attribute, $value, $fail);
                }
            ]
        ];
    }

    public function attributes()
    {
        return [
            'finalidade_id' => 'finalidade',
            'tipo_imovel_id' => 'tipo de imóvel',
            'precomin' => 'preço mínimo',
            'precomax' => 'preço máximo',
            'incluir_iptu_e_cond' => 'incluir IPTU e condomínio',
            'aceita_permuta' => 'aceita permuta',
            'tourvirtual' => 'tour virtual',
            'dormitorios' => 'dormitórios',
            'wc' => 'banheiros',
            'areamin' => 'área mínima',
            'areamax' => 'área máxima'
        ];
    }

    private function validLocations($attribute, $value, $fail)
    {
        $errorMessage = 'Uma das localidades selecionadas é inválida.';

        foreach (explode(',', $value) as $location) {
            $exploded = explode('_', $location);

            if (!isset($exploded[0]) || !isset($exploded[1])) {
                $fail($errorMessage);
            }

            $model = false;

            if ($exploded[0] === 'city') {
                $model = Cidade::class;
            }

            if ($exploded[0] === 'district') {
                $model = Bairro::class;
            }

            if (!$model) {
                $fail($errorMessage);
            }

            $registerExists = $model::where('id', $exploded[1])->exists();

            if (!$registerExists) {
                $fail($errorMessage);
            }
        }
    }

    private function validProximities($attribute, $value, $fail)
    {
        $validProximities = [
            'NOME_METRO_1',
            'NOME_ESCOLA_1',
            'NOME_ONIBUS_1',
            'SHOPPING_NOME1',
            'NOME_CICLO_1',
            'NOME_HOSPITAL_1',
            'FEIRA_NOME_1',
            'PARQUE_1',
            'NOME_CLUBE_1'
        ];

        foreach ($value as $proximity) {
            if (!in_array($proximity, $validProximities)) {
                $fail('Uma das localidades selecionada é inválida.');
            }
        }
    }

    protected function prepareForValidation()
    {
        if ($this->precomin) {
            $this->merge([
                'precomin' => str_replace(['.', ','], ['', '.'], $this->precomin)
            ]);
        }

        if ($this->precomax) {
            $this->merge([
                'precomax' => str_replace(['.', ','], ['', '.'], $this->precomax)
            ]);
        }
    }
}
