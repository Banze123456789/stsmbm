<?php

namespace App\Http\Requests\Almoxarifado;

use Illuminate\Foundation\Http\FormRequest;


class NecessidadeCompraRequest extends FormRequest
{


    public function authorize(): bool
    {
        return true;
    }






    public function rules(): array
    {

        return [


            'material_id' => [

                'required',

                'integer',

                'exists:almoxarifado_materiais,id',

            ],




            'quantidade_necessaria' => [

                'required',

                'integer',

                'min:1',

            ],




            'justificativa' => [

                'nullable',

                'string',

                'max:2000',

            ],


        ];

    }








    public function messages(): array
    {

        return [


            'material_id.required' =>

                'Informe o material.',



            'material_id.integer' =>

                'Material inválido.',



            'material_id.exists' =>

                'Material não encontrado.',




            'quantidade_necessaria.required' =>

                'Informe a quantidade necessária.',



            'quantidade_necessaria.integer' =>

                'A quantidade deve ser um número inteiro.',



            'quantidade_necessaria.min' =>

                'A quantidade deve ser maior que zero.',



        ];

    }








    public function attributes(): array
    {

        return [


            'material_id' =>

                'Material',



            'quantidade_necessaria' =>

                'Quantidade necessária',



            'justificativa' =>

                'Justificativa',



        ];

    }



}