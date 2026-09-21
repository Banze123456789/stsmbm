<?php

namespace App\Http\Requests\Transportes;

use Illuminate\Foundation\Http\FormRequest;

class MotoristaRequest extends FormRequest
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
        return [

            'tipo' => [
                'required',
                'string',
                'in:MOTORISTA,MOTOBOY',
            ],


            'nome' => [
                'required',
                'string',
                'max:150',
            ],


            'telefone' => [
                'nullable',
                'string',
                'max:30',
            ],


            'cnh' => [
                'required',
                'string',
                'max:30',
            ],


            'validade_cnh' => [
                'required',
                'date',
            ],


            'ativo' => [
                'nullable',
                'boolean',
            ],

        ];
    }


    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [

            'tipo.required' =>
                'Informe o tipo do cadastro.',

            'tipo.in' =>
                'O tipo deve ser Motorista ou Motoboy.',


            'nome.required' =>
                'Informe o nome do motorista ou motoboy.',


            'cnh.required' =>
                'Informe a CNH do motorista ou motoboy.',


            'validade_cnh.required' =>
                'Informe a validade da CNH.',


            'validade_cnh.date' =>
                'Informe uma data válida para a CNH.',

        ];
    }
}