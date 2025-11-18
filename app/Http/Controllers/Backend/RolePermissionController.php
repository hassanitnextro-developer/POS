<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RolePermissionController extends Controller
{
    public function showPage(){
        $role = Role::latest()->get();
        return view('dashboard-Pages.roles-permissions.roleList', [
            'role' => $role
        ]);
    }

    public function addRole(Request $request){
        $request->validate([
            'role' => 'required|string|max:255'
        ]);
        $role = new Role;
        $role->role = $request->role;
        $role->save();
        return redirect()->route('listRole')->with('success','Role Added Successfully');
    }

    public function showPermission(){
        $permission = Permission::latest()->get();
        return view('dashboard-Pages.roles-permissions.permissions', [
            'permission' => $permission
        ]);
    }


    public function addPermission(Request $request){
        $request->validate([
            'permission' => 'required|string|max:255'
        ]);

        $permission = new Permission;
        $permission->permission = $request->permission;
        $permission->slug = Str::slug($request->permission, '-');
        $permission->save();

        return redirect()->route('showPermission')->with('success','Permission Added Successfully');
    }

    public function assignPermission($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $assignedPermissions = $role->permissions->pluck('id')->toArray();

        return view('dashboard-Pages.roles-permissions.assignPermission', compact('role', 'permissions', 'assignedPermissions'));
    }

    public function storeAssignedPermission(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->has_full_access = $request->has('has_full_access') ? 1 : 0;
        $role->save();

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('listRole')->with('success', 'Permissions assigned successfully with access settings!');
    }

    public function updateRole(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:roles,id',
            'role' => 'required|string|max:255',
        ]);

        $role = Role::find($request->id);
        $role->role = $request->role;
        $role->save();

        return redirect()->back()->with('success', 'Role updated successfully!');
    }

    public function roleDelete($id){
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect()->route('listRole')->with('success','Role Deleted Successfully!');
    }

    // ✅ Update permission (slug NOT updated)
    public function updatePermission(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:permissions,id',
            'permission' => 'required|string|max:255',
        ]);

        $permission = Permission::find($request->id);
        $permission->permission = $request->permission;
        // ❌ Don't touch slug here
        $permission->save();

        return redirect()->back()->with('success', 'Permission updated successfully!');
    }

    public function permissionDelete($id){
        $permission = Permission::findOrFail($id);
        $permission->delete();
        return redirect()->back()->with('success','Permission Deleted Successfully!');
    }
}
