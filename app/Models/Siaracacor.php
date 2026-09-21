<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siaracacor extends Model
{
    public $timestamps = false;
    protected $table = 'siaracacor';
    protected $primaryKey = 'siaracacorid';
   // public $incrementing = true;
    protected $fillable = ['siaracacorid', 'siaracacordc', 'ativo'

    ];
}
