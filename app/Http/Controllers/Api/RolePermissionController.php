<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
class RolePermissionController extends Controller
{
    // ✅ 1. List all roles
    public function listRoles()
    {
        $roles = Role::with('permissions')->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'All roles fetched successfully!',
            'roles' => $roles
        ]);
    }

    // ✅ 2. Add new role
    public function addRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $role = Role::create(['role' => $request->role]);

        return response()->json([
            'status' => true,
            'message' => 'Role added successfully!',
            'role' => $role
        ]);
    }
    public function editRole($id){
        $role=Role::find($id);
        if(!$role){
            return response()->json([
                'status'=>false,
                'message'=>'Role Not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Role Fetched',
            'role'=>$role
        ]);
    }

    // ✅ 3. Update role
    public function updateRole(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $role = Role::find($id);
        if(!$role){
            return response()->json([
                'status'=>false,
                'message'=>'Role Not found'
            ]);
        }
        $role->update(['role' => $request->role]);

        return response()->json([
            'status' => true,
            'message' => 'Role updated successfully!',
            'role' => $role
        ]);
    }

    // ✅ 4. Delete role
    public function deleteRole($id)
    {
        $role = Role::find($id);
        if(!$role){
            return response()->json([
                'status'=>false,
                'message'=>'Role Not found'
            ]);
        }
        $role->delete();

        return response()->json([
            'status' => true,
            'message' => 'Role deleted successfully!'
        ]);
    }

    // ✅ 5. List all permissions
    public function listPermissions()
    {
        $permissions = Permission::latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'All permissions fetched successfully!',
            'permissions' => $permissions
        ]);
    }

    // ✅ 6. Add new permission
    public function addPermission(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'permission' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $permission = new Permission;
        $permission->permission = $request->permission;
        $permission->slug = Str::slug($request->permission, '-');
        $permission->save();
        return response()->json([
            'status' => true,
            'message' => 'Permission added successfully!',
            'permission' => $permission
        ]);
    }
    public function editPermission($id){
        $permission=Permission::find($id);
        if(!$permission){
            return response()->json([
                'status'=>false,
                'message'=>'Permission Not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Permission Fetched',
            'permission'=>$permission
        ]);
    }

    // ✅ 7. Update permission
    public function updatePermission(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'permission' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $permission = Permission::find($id);
        if(!$permission){
            return response()->json([
                'status'=>false,
                'message'=>'Permission Not found'
            ]);
        }
        $permission->update(['permission' => $request->permission]);

        return response()->json([
            'status' => true,
            'message' => 'Permission updated successfully!',
            'permission' => $permission
        ]);
    }

    // ✅ 8. Delete permission
    public function deletePermission($id)
    {
        $permission = Permission::find($id);
        if(!$permission){
            return response()->json([
                'status'=>false,
                'message'=>'Permission Not found'
            ]);
        }
        $permission->delete();

        return response()->json([
            'status' => true,
            'message' => 'Permission deleted successfully!'
        ]);
    }

    // ✅ 9. Assign permissions to a role
    public function assignPermissions(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'permissions' => 'array|required',
            'permissions.*' => 'exists:permissions,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $role = Role::find($id);
        if(!$role){
            return response()->json([
                'status'=>false,
                'message'=>'Role Not found'
            ]);
        }
        $role->has_full_access = $request->boolean('has_full_access');
        $role->save();
        $role->permissions()->sync($request->permissions ?? []);



        return response()->json([
            'status' => true,
            'message' => 'Permissions assigned successfully!',
            'role' => $role->load('permissions')
        ]);
    }

    // ✅ 10. Get permissions of a specific role
    public function getRolePermissions($id)
{
    $role = Role::with('permissions')->find($id);
    if(!$role){
        return response()->json([
            'status'=>false,
            'message'=>'Role Not found'
        ]);
    }

    $allPermissions = Permission::select('id', 'permission')->get();
    $assignedIds = $role->permissions->pluck('id');

    $permissions = $allPermissions->map(function ($perm) use ($assignedIds) {
        $perm->assigned = $assignedIds->contains($perm->id);
        return $perm;
    });

    return response()->json([
        'status' => true,
        'message' => 'Role permissions fetched successfully!',
        'role' => [
            'id' => $role->id,
            'role' => $role->role,
            'has_full_access' => $role->has_full_access,
        ],
        'permissions' => $permissions
    ]);
}

}
