<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProteseTipo extends Model
{
    protected $table = 'proteses_tipos';
    protected $primaryKey = 'id_protese_tipo';

    // Informe ao Laravel que a chave é autoincremento (serial no Postgres)
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = ['descricao', 'ativo', 'codigo'];
}