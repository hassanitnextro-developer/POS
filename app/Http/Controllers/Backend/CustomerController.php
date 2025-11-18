<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
{
    public function customer(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->latest()->get();
        }else{
            $customer=Customer::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.customer.customers',[
            'customer'=>$customer
        ]);
    }
    public function addCustomer(Request $request){
        $request->validate([
            'customer_name'=>'required|string',
            'country'=>"nullable|string",
            'image'=>'nullable|image',
            'email'=>'nullable|email',
            'phone'=>'nullable|integer',
            'city'=>'nullable|string',
            'description'=>'nullable|string',
            'address'=>'nullable|string'
        ]);
        $customer=new Customer();
        $customer->user_id=Auth::user()->id;
        $customer->customer_name=$request->customer_name;
        $customer->phone=$request->phone;
        $customer->email=$request->email;
        $customer->address=$request->address;
        $customer->description=$request->description;
        $customer->city=$request->city;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/customer'),$imageName);
            $customer->image='upload/customer/'.$imageName;
        }
        $customer->save();
        return redirect()->back()->with('success','Customer Added Successfully!');
    }
    public function updateCustomer(Request $request){
        $customer=Customer::find($request->id);
        $request->validate([
            'customer_name'=>'required|string',
            'country'=>"nullable|string",
            'image'=>'nullable|image',
            'email'=>'nullable|email',
            'phone'=>'nullable|integer',
            'city'=>'nullable|string',
            'description'=>'nullable|string',
            'address'=>'nullable|string'
        ]);
        $customer->user_id=Auth::user()->id;
        $customer->customer_name=$request->customer_name;
        $customer->phone=$request->phone;
        $customer->email=$request->email;
        $customer->address=$request->address;
        $customer->description=$request->description;
        $customer->city=$request->city;
        if($request->hasFile('image')){
            if($customer->image){
                $path=public_path($customer->image);
                if(file_exists($path)){
                    unlink($path);
                }
            }
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/customer'),$imageName);
            $customer->image="upload/customer/".$imageName;
        }
        $customer->save();
        return redirect()->back()->with('success','Customer Updated Successfully!');
    }
    public function deleteCustomer($id){
        $customer=Customer::find($id);
        if($customer->image){
            $path=public_path($customer->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $customer->delete();
        return redirect()->back();
    }
    public function customerDetail($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->find($id);
        }else{
            $customer=Customer::where('user_id',$user->id)->find($id);
        }
        return view('dashboard-Pages.customer.detail-customer',[
            'customer'=>$customer
        ]);
    }
}
