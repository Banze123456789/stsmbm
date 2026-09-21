<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\Rolehaspermission;
use Spatie\Permission\Exceptions\RoleAlreadyExists;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index() {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function create() {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    
    public function store(Request $request) {

      // dd($request);
          $role = Role::create(['name' => $request->name]);
      
         foreach ($request->permissions as $permissionId) {

        // echo $permissionId."<br>";
        Rolehaspermission::create([
            'permission_id' => $permissionId,
            'role_id'       => $role->id
        ]);
    }


      //  $role->syncPermissions($request->permissions); // Sincroniza as permissões marcadas

        return redirect()->route('roles.index')->with('info', 'Role criada com sucesso!');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        
        // Buscamos as IDs das permissões que este cargo já possui para marcar no checkbox
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }
   
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            // Busca todas as permissões cujos IDs foram enviados no formulário
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            
            // Sincroniza usando os objetos (o Spatie aceita coleções de objetos)
            $role->syncPermissions($permissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('roles.index')->with('success', 'Cargo atualizado!');
    }
}
