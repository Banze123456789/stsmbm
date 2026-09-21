<?php
namespace App\Models\PainelChamador;

use Illuminate\Database\Eloquent\Model;

class PainelFila extends Model
{
    protected $table = 'painel_filas';
    protected $fillable = ['painel_setoresespecialidades_id', 'nome', 'prioridade'];

    public function setorEspecialidade()
    {
        return $this->belongsTo(PainelSetorEspecialidade::class, 'painel_setoresespecialidades_id');
    }
}