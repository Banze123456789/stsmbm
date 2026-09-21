<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class EquipamentoStatus extends Model
{

    use HasFactory;



    protected $table = 'equipamento_status';




    protected $fillable = [

        'descricao',

        'cor',

        'ordem',

        'ativo',

        'created_by',

        'updated_by'

    ];






    protected $casts = [

        'ativo' => 'boolean',

    ];








    public function movimentacoes()
    {

        return $this->hasMany(

            EquipamentoMovimentacao::class,

            'equipamento_status_id'

        );

    }


}