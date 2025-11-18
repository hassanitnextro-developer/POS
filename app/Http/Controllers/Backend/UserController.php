<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function create()
    {

    // ✅ admin role ko hatao
    $roles = Role::where('role', '!=', 'admin')->get();

        return view('dashboard-Pages.Users.addUser', compact('roles'));
    }

    // Store New User
    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'phone'=>$request->phone
        ]);

        return redirect()->route('indexUser')->with('success', 'User created successfully!');
    }
    public function indexUser(){
        $user=User::with('role')->latest()->get();
        return view('dashboard-Pages.Users.indexUser',[
            'users'=>$user
        ]);
    }
    public function deleteUser($id){
        $user=User::find($id);
        $user->delete();
        return redirect()->route('indexUser');
    }

}
