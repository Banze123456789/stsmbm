<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sts extends Model
{
     public $timestamps = false;
       protected $table = 'sts';
       protected $primaryKey = 'id_sts';
       public $incrementing = true;
       protected $fillable = ['id_sts', 'descricao','ativo'
       
       ];
}
