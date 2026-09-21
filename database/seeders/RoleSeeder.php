<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

public function run()
{
    // Criar permissões
    Permission::create(['name' => 'gerenciar-usuarios']);
    
    // Criar role e atribuir permissão
    $roleAdmin = Role::create(['name' => 'admin']);
    $roleAdmin->givePermissionTo('gerenciar-usuarios');

    // Atribuir ao primeiro usuário
    $user = \App\Models\User::find(1);
    $user->assignRole('admin');
}
