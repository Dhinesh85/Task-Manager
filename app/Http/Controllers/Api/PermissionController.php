<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Show all roles with their permissions
     */
    public function index()
    {
       
        $roles = Role::all();

        return view('menu.permission', compact('roles'));
    }

    
    public function updateAll(Request $request)
    {
        $rolesData = $request->input('roles', []);

        foreach($rolesData as $roleId => $permissions) {
            $role = Role::find($roleId);
            if($role) {
                $role->update([
                    'can_create' => isset($permissions['can_create']),
                    'can_view'   => isset($permissions['can_view']),
                    'can_update' => isset($permissions['can_update']),
                    'can_delete' => isset($permissions['can_delete']),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Role permissions updated successfully.');
    }
}
