<?php

namespace App\Models\PassaPlantao;

use Illuminate\Database\Eloquent\Model;

class PassaplantaoPrioridade extends Model
{
    protected $table = 'passaplantao_prioridade';

    public $timestamps = false;

    protected $fillable = [
        'prioridade',
        'ativo',
    ];

    public function passaplantoes()
    {
        return $this->hasMany(Passaplantao::class, 'passaplantao_prioridade_id');
    }
}