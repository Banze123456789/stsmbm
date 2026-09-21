<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cbo extends Model
{
   
    public $timestamps = false;
    protected $table = 'cbo';
    protected $primaryKey = 'id_cbo';
    public $incrementing = true;
    // protected $fillable = [
    
    // ];
}
