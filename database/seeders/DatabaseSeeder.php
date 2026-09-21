<?php
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

$role = Role::create(['name' => 'admin']);
$permission = Permission::create(['name' => 'gerenciar-usuarios']);
$role->givePermissionTo($permission);

$user = App\Models\User::find(1);
$user->assignRole('admin');
