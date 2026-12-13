<?php
namespace App\Models\BancoDente;

use Illuminate\Database\Eloquent\Model;
use App\Models\Paciente;

class BancoDente extends Model
{
    protected $table = 'banco_dentes';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'codigo_rastreabilidade',
        'idunidade',
        'idpaciente',
        'data_extracao',
        'dentes_extraidos',
        'tcle_pep',
        'observacoes',
    ];

    protected $casts = [
        'data_extracao' => 'date',
        'tcle_pep' => 'boolean',
    ];

    /**
     * Paciente relacionado ao registro do Banco de Dentes.
     */
    public function paciente()
    {
        return $this->belongsTo(
            Paciente::class,
            'idpaciente',
            'idpaciente'
        );
    }
}
