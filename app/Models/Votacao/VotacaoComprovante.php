<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class VotacaoComprovante extends Model
{

    protected $table = 'votacao_comprovantes';



    protected $fillable = [
        'voto_id',
        'codigo',
        'cpf',
        'email',
        'data_emissao'
    ];



    protected $casts = [
        'data_emissao' => 'datetime'
    ];





    public function voto()
    {
        return $this->belongsTo(
            VotacaoVoto::class,
            'voto_id'
        );
    }





    /**
     * CPF mascarado para exibição
     *
     * Exemplo:
     * 12345678901
     *
     * retorna:
     * ***.***.***-01
     */
    public function getCpfMascaradoAttribute()
    {


        if(!$this->cpf){

            return '-';

        }



        $cpf = preg_replace(
            '/\D/',
            '',
            $this->cpf
        );



        if(strlen($cpf) != 11){

            return '-';

        }



        return '***.***.***-' .
            substr($cpf, -2);


    }


}