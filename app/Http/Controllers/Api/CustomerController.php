<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
class CustomerController extends Controller
{
    public function allCustomer(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->latest()->get();
        }else{
            $customer=Customer::where('user_id',$user->id)->with('user')->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'All Customer Data Fetched Successfully!',
            'customers'=>$customer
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
        return response()->json([
            'status'=>true,
            'message'=>'Customer Added',
            'customer'=>$customer
        ]);
    }
    public function editCustomer($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->find($id);
        }else{
            $customer=Customer::where('user_id',$user->id)->find($id);
        }
        if(!$customer){
            return response()->json([
                'status'=>true,
                'message'=>'error'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Fetched Successfully!',
            'customer'=>$customer
        ]);
    }
    public function updateCustomer(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->find($id);
        }else{
            $customer=Customer::where('user_id',$user->id)->find($id);
        }
        if(!$customer){
            return response()->json([
                'status'=>true,
                'message'=>'error'
            ]);
        }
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
            $customer->image='upload/customer/'.$imageName;
        }
        $customer->save();
        return response()->json([
            'status'=>true,
            'message'=>'Customer Updated',
            'customer'=>$customer
        ]);
    }
    public function deleteCustomer($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->find($id);
        }else{
            $customer=Customer::where('user_id',$user->id)->find($id);
        }
        if(!$customer){
            return response()->json([
                'status'=>true,
                'message'=>'error'
            ]);
        }
        if($customer->image){
            $path=public_path($customer->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $customer->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Customer Deleted'
        ]);
    }
    public function customerDetail($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $customer=Customer::with('user')->find($id);
        }else{
            $customer=Customer::where('user_id',$user->id)->with('user')->find($id);
        }
        if(!$customer){
            return response()->json([
                'status'=>true,
                'message'=>'error'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Customer data fetched',
            'customer'=>$customer
        ]);

    }
}
