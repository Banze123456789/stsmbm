<?php

namespace App\Http\Requests\Almoxarifado;

use Illuminate\Foundation\Http\FormRequest;

class AprovacaoRequest extends FormRequest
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

            'itens' => [
                'required',
                'array',
                'min:1',
            ],

            'itens.*.id' => [
                'required',
                'integer',
                'exists:almoxarifado_solicitacao_itens,id',
            ],

            'itens.*.quantidade_aprovada' => [
                'required',
                'integer',
                'min:0',
            ],

            'observacao' => [
                'nullable',
                'max:1000',
            ],

        ];
    }

    /**
     * Mensagens.
     */
    public function messages(): array
    {
        return [

            'itens.required' => 'Nenhum item informado.',

            'itens.min' => 'Nenhum item informado.',

        ];
    }

    /**
     * Nome amigável.
     */
    public function attributes(): array
    {
        return [

            'observacao' => 'Observação',

        ];
    }
}