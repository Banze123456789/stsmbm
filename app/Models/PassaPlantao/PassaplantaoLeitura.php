<?php

namespace App\Models\PassaPlantao;

use Illuminate\Database\Eloquent\Model;

class PassaplantaoLeitura extends Model
{
    protected $table = 'passaplantao_leituras';

    protected $fillable = [
        'passaplantao_id',
        'usuario_id',
        'lido_em'
    ];

    public $timestamps = true;

    /**
     * Relacionamento com PassaPlantão
     */
    public function passaplantao()
    {
        return $this->belongsTo(PassaPlantao::class, 'passaplantao_id');
    }

    /**
     * Relacionamento com usuário
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}