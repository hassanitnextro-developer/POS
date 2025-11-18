<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
class DashboardController extends Controller
{
    public function showLogin(){
        return view('dashboard-Pages.login');
    }
    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:8'
        ]);
        $user=User::where('email',$request->email)->first();
        if(!$user){
            return back()->with('fail','Email not found');
        }
        if(!Hash::check($request->password,$user->password)){
            return back()->with('fail','Password is incorect');
        }
        // if($user->role !=="admin"){
        //     return back()->with('fail','Unathurized person');
        // }
        Auth::login($user);
        if($user->role =="admin"){
            return redirect()->route('adminPanel')->with('success','Admin Login Successfully');
        }elseif($user->role=="vendor"){
            return redirect()->route('adminPanel')->with('success','Vendor Login Successfully');
        }else{
            return redirect()->route('adminPanel')->with('success','Login Successfully');
        }


    }
    public function index(){
        return view('dashboard-Pages.index');
    }
    // logout function
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success','You have been logout Successfuly');
    }
}
