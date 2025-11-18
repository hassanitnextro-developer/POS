<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // update profile
    public function showProfile(){
        $admin=Auth::user();
        return view('dashboard-Pages.updateProfile',[
            'admin'=>$admin
        ]);
    }
    public function updateProfile(Request $request){
        $request->validate([
            'fname'=>'required|string',
            'lname'=>'required|string',
            'phone'=>'required|integer',
            'password'=>'nullable|min:8',
            'image'=>'nullable|image'
        ]);
        $admin=Auth::user();
        $admin->fname=$request->fname;
        $admin->lname=$request->lname;
        $admin->email=$request->email;
        $admin->phone=$request->phone;
        if($request->password){
            $admin->password=Hash::make($request->password);
        }
        if ($request->hasFile('image')) {
            if ($admin->image) {
                $path = public_path($admin->image);
                if (file_exists($path)) {
                    unlink($path);
                }
        }
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalExtension(); // ← dot lagaya hai
            $image->move(public_path('upload'), $imageName);

            $admin->image = 'upload/'.$imageName;
        }

        $admin->save();
        return redirect()->route('showProfile')->with('success','Admin Profile Updated');
    }
    // employee crud
    public function empForm(){
        return view('dashboard-Pages.employeeForm');
    }
    public function storeEmp(Request $request){
        $request->validate([
            'fname'   => 'required|string|max:255',
            'lname'   => 'required|string|max:255',
            'email'   => 'required|email|unique:employees,email',
            'image'   => 'nullable|image',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'country' => 'required|string',
            'state'   => 'required|string',
            'city'    => 'nullable|string',
            'postal'  => 'required|integer',
        ]);
        $emp=new Employee();
        $emp->user_id=Auth::user()->id;
        $emp->fname=$request->fname;
        $emp->lname=$request->lname;
        $emp->email=$request->email;
        $emp->phone=$request->phone;
        $emp->country=$request->country;
        $emp->city=$request->city;
        $emp->postal=$request->postal;
        $emp->state=$request->state;
        $emp->address=$request->address;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalExtension(); // ← dot lagaya hai
            $image->move(public_path('upload'), $imageName);

            $emp->image = 'upload/'.$imageName;
        }
        $emp->save();
        return redirect()->route('listEmp')->with('success','Employee Added Successfuly');
    }
    // list of employee
    public function listEmp(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $emp=Employee::with('user')->latest()->get();
        }else{
            $emp=Employee::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.employee.listEmplyee',[
            'emp'=>$emp
        ]);
    }
    public function updateEmp(Request $request, $id)
    {
        $emp = Employee::findOrFail($id);
        $emp->user_id=Auth::user()->id;
        $emp->fname   = $request->fname;
        $emp->lname   = $request->lname;
        $emp->email   = $request->email;
        $emp->phone   = $request->phone;
        $emp->country = $request->country;
        $emp->city    = $request->city;
        $emp->state   = $request->state;
        $emp->address = $request->address;
        $emp->postal  = $request->postal;
        if ($request->hasFile('image')) {
            if ($emp->image && file_exists(public_path($emp->image))) {
                unlink(public_path($emp->image));
            }
            $image      = $request->file('image');
            $imageName  = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/employees'), $imageName);
            $emp->image = 'uploads/employees/'.$imageName;
        }
        $emp->save();
        return response()->json([
            'status' => true,
            'success' => 'Employee updated successfully',
            'image'   => $emp->image ? asset($emp->image) : null,
        ]);
    }
    public function deleteEmp($id){
        $emp=Employee::findOrFail($id);
        if($emp->image){
            $path=public_path($emp->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $emp->delete();
        return redirect()->route('listEmp')->with('success','Employee Deleted Succeessfuly');
    }




}