<?php


namespace App\Models\PassaPlantao;

use Illuminate\Database\Eloquent\Model;

class PassaplantaoUsuario extends Model
{
    protected $table = 'passaplantao_usuarios';


    protected $fillable = [

        'usuarios_id',
        'ativo',
        'created_by',
        'updated_by'

    ];


    protected $casts = [

        'ativo' => 'boolean'

    ];


    public function usuario()
    {
        return $this->belongsTo(
            Usuario::class,
            'usuarios_id',
            'id'
        );
    }


    public function cadastradoPor()
    {
        return $this->belongsTo(
            Usuario::class,
            'created_by',
            'id'
        );
    }


    public function alteradoPor()
    {
        return $this->belongsTo(
            Usuario::class,
            'updated_by',
            'id'
        );
    }
}