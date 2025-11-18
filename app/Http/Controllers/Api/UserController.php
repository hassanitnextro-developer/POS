<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {
        $user=Auth::user();
        if($user->role->has_full_access){
            $users = User::with('role.permissions')
            ->whereHas('role', function($q) {
                $q->where('role', '!=', 'admin');
            })
            ->latest()
            ->get();
        }else {
            $users = [];
        }


        return response()->json([
            'status' => true,
            'message' => 'All users fetched successfully!',
            'users' => $users
        ]);
    }
    public function getRoles()
    {
        $roles = Role::where('role', '!=', 'admin')->get();

        return response()->json([
            'status' => true,
            'message' => 'All roles fetched successfully!',
            'roles' => $roles
        ]);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User created successfully!',
            'user' => $user->load('role')
        ]);
    }
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found!'
            ], 404);
        }
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully!'
        ]);
    }
}
