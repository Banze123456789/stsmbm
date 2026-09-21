<?php

namespace App\Http\Requests\Transportes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VeiculoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $veiculo = $this->route('veiculo');

        return [

            'descricao' => [
                'required',
                'string',
                'max:100',
            ],

            'modelo' => [
                'required',
                'string',
                'max:100',
            ],

            'placa' => [
                'required',
                'string',
                'max:10',
                Rule::unique('transportes_veiculos', 'placa')->ignore($veiculo),
            ],

            'capacidade' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],

            'observacao' => [
                'nullable',
                'string',
            ],

            'ativo' => [
                'nullable',
                'boolean',
            ],

        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            'descricao.required' => 'Informe a descrição do veículo.',

            'modelo.required' => 'Informe o modelo do veículo.',

            'placa.required' => 'Informe a placa.',

            'placa.unique' => 'Já existe um veículo cadastrado com esta placa.',

            'capacidade.required' => 'Informe a capacidade de passageiros.',

            'capacidade.integer' => 'A capacidade deve ser um número inteiro.',

            'capacidade.min' => 'A capacidade deve ser maior que zero.',

        ];
    }
}