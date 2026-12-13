<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Criar permissões
        Permission::firstOrCreate(['name' => 'gerenciar-usuarios']);

        // Criar role e atribuir permissão
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleAdmin->givePermissionTo('gerenciar-usuarios');

        // Atribuir ao primeiro usuário
        $user = \App\Models\User::find(1);

        if ($user) {
            $user->assignRole($roleAdmin);
        }
    }
}
