<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class EquipamentoCategoria extends Model
{

    use HasFactory;



    protected $table = 'equipamento_categorias';




    protected $fillable = [

        'descricao',

        'ativo',

        'created_by',

        'updated_by'

    ];







    protected $casts = [

        'ativo' => 'boolean',

    ];







    /**
     * Equipamentos pertencentes à categoria
     */
    public function equipamentos()
    {

        return $this->hasMany(

            Equipamento::class,

            'equipamento_categoria_id'

        );

    }


}