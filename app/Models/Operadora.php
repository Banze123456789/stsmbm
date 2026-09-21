<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operadora extends Model
{
    public $timestamps = false;
    protected $table = 'operadoras';
    protected $primaryKey = 'idoperadora';
   // public $incrementing = true;
    protected $fillable = ['idoperadora', 'operadora', 'codigo', 'ordenacao'

    ];
}
