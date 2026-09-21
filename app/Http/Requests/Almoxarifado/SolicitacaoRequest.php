<?php

namespace App\Http\Requests\Almoxarifado;

use Illuminate\Foundation\Http\FormRequest;

class SolicitacaoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [

            'idunidade' => [
                'required',
                'integer',
                'exists:unidades,idunidade',
            ],

            'observacao' => [
                'nullable',
                'max:1000',
            ],

            'itens' => [
                'required',
                'array',
                'min:1',
            ],

            'itens.*.material_id' => [
                'required',
                'integer',
                'exists:almoxarifado_materiais,id',
            ],

            'itens.*.quantidade' => [
                'required',
                'integer',
                'min:1',
            ],

        ];
    }

    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [

            'idunidade.required' => 'Informe a unidade solicitante.',

            'idunidade.exists' => 'A unidade informada é inválida.',

            'itens.required' => 'Adicione pelo menos um item.',

            'itens.min' => 'Adicione pelo menos um item.',

        ];
    }

    /**
     * Nome amigável dos campos.
     */
    public function attributes(): array
    {
        return [

            'idunidade' => 'Unidade',

            'observacao' => 'Observação',

        ];
    }
}