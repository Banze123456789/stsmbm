<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rolehaspermission extends Model
{
    public $timestamps = false;
    protected $table = 'role_has_permissions';
    protected $primaryKey = 'permission_id';
    public $incrementing = true;
    protected $fillable = ['permission_id', 'role_id'
    
       ];
}
