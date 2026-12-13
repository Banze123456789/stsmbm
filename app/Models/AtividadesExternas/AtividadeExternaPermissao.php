<?php

namespace App\Models\AtividadesExternas;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AtividadeExternaPermissao extends Model
{
    protected $table = 'atividades_externas_permissoes';

    protected $fillable = [
        'idusuario',
        'ativo',
    ]; 

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'idusuario',
            'id'
        ); 
    }
}