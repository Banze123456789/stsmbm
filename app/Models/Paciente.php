<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    public $timestamps = false;
    protected $table = 'pacientes';
    protected $primaryKey = 'idpaciente';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'idpaciente',
        'cartaosus',
        'paciente',
        'mae',
        'datanascimento',
        'sexo',
        'endereco', 
        'numero',
        'complemento',
        'bairro',
        'cep',
        'documento',
        'apagado',
        'telefone',
        'idunidade',
        'siaracacorid',
        'datacadastro',
        'idoperadora',
        'celular',
        'gestante',
        'equipe', 
        'micro',
        'familia',
        'nomesocial',
        'cpf'

    ];

        public function setPacienteAttribute($value)
        {
            $this->attributes['paciente'] = mb_strtoupper($value, 'UTF-8');
           
        }
        public function setMaeAttribute($value)
        {
            $this->attributes['mae'] = mb_strtoupper($value, 'UTF-8');
           
        }
        public function setnomesocialAttribute($value)
        {
            $this->attributes['nomesocial'] = mb_strtoupper($value, 'UTF-8');
           
        }
}
