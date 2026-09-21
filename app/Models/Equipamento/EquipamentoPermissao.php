<?php

namespace App\Models\Equipamento;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class EquipamentoPermissao extends Model
{

    use HasFactory;



    protected $table = 'equipamento_permissoes';




    protected $fillable = [

        'usuarios_id',

        'ativo',

        'created_by',

        'updated_by'

    ];






    protected $casts = [

        'ativo' => 'boolean',

    ];







    public function usuario()
    {

        return $this->belongsTo(

            User::class,

            'usuarios_id'

        );

    }


}