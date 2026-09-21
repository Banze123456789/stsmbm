<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Equipamento extends Model
{

    use HasFactory;



    protected $table = 'equipamentos';




    protected $fillable = [

        'equipamento_categoria_id',
        'descricao',
        'marca',
        'modelo',
        'observacao',
        'foto',
        'ativo',
        'created_by',
        'updated_by'

    ];





    protected $casts = [

        'ativo' => 'boolean',

    ];







    /**
     * Categoria do equipamento
     */
    public function categoria()
    {

        return $this->belongsTo(

            EquipamentoCategoria::class,

            'equipamento_categoria_id'

        );

    }







    /**
     * Atendimentos do equipamento
     */
    public function atendimentos()
    {

        return $this->hasMany(

            EquipamentoAtendimento::class,

            'equipamento_id'

        );

    }







    /**
     * Último atendimento
     */
    public function ultimoAtendimento()
    {

        return $this->hasOne(

            EquipamentoAtendimento::class,

            'equipamento_id'

        )
        ->latestOfMany();

    }



}