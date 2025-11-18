<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Warehouse;
use App\Models\User;

class SupplierController extends Controller
{
    public function listSupply(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $supplier=Supplier::with('warehouse','user')->latest()->get();
        }else{
            $supplier=Supplier::where('user_id',$user->id)->with('warehouse','user')->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'All Supplier Fetched',
            'Supplier'=>$supplier
        ]);
    }
    public function warehouseForSupplierForm()
    {
        $user = Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warehouse = Warehouse::where('user_id', $admin->id)->latest()->get();
        }else{
            $warehouse = Warehouse::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status' => true,
            'warehouse' => $warehouse
        ]);
    }
    public function addSupply(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:suppliers,email',
            'phone' => 'required|string|max:20',
            'address'=>'required|string',
            'description'=>'required|string|max:600',
            'city'=>'required|string',
            'country'=>'required|string',
            'image'=>'nullable|image',
            'warehouse_id'=>'required|exists:warehouses,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $supplier=new Supplier();
        $supplier->user_id=Auth::user()->id;
        $supplier->warehouse_id=$request->warehouse_id;
        $supplier->name=$request->name;
        $supplier->email=$request->email;
        $supplier->phone=$request->phone;
        $supplier->city=$request->city;
        $supplier->country=$request->country;
        $supplier->address=$request->address;
        $supplier->description=$request->description;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/supplier'),$imageName);
            $supplier->image='upload/supplier/'.$imageName;
        }
        $supplier->save();
        return response()->json([
            'status'=>true,
            'message'=>'Supplier Added',
            'supplier'=>$supplier
        ]);
    }
    public function editSupplier($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $supplier=Supplier::with('warehouse')->find($id);
        }else{
            $supplier=Supplier::where('user_id',$user->id)->with('warehouse')->find($id);
        }
        if(!$supplier){
            return response()->json([
                'status'=>false,
                'message'=>'Not Found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Supplier Fetched',
            'supplier'=>$supplier
        ]);
    }
    // ✅ Update supplier
    public function updateSupply(Request $request, $id)
    {
        $user=Auth::user();
        if($user->role->has_full_access){
            $supplier=Supplier::find($id);
        }else{
            $supplier=Supplier::where('user_id',$user->id)->find($id);
        }
        if(!$supplier){
            return response()->json([
                'status'=>false,
                'message'=>'Not Found'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:suppliers,email,' . $id,
            'phone' => 'required|string|max:20',
            'address'=>'required|string',
            'description'=>'required|string|max:600',
            'city'=>'required|string',
            'country'=>'required|string',
            'image'=>'nullable|image',
            'warehouse_id'=>'required|exists:warehouses,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $supplier->user_id=Auth::user()->id;
        $supplier->warehouse_id=$request->warehouse_id;
        $supplier->update($request->only(['name', 'email', 'phone', 'address', 'description', 'city', 'country']));

        if ($request->hasFile('image')) {
            if ($supplier->image && file_exists(public_path($supplier->image))) {
                unlink(public_path($supplier->image));
            }

            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/supplier'), $imageName);
            $supplier->image = 'upload/supplier/' . $imageName;
            $supplier->save();
        }
        return response()->json([
            'status'=>true,
            'message'=>'Supplier Updated',
            'supplier'=>$supplier
        ]);

    }
    public function deleteSupply($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $supplier=Supplier::find($id);
        }else{
            $supplier=Supplier::where('user_id',$user->id)->find($id);
        }
        if(!$supplier){
            return response()->json([
                'status'=>false,
                'message'=>'Not Found'
            ]);
        }
        if($supplier->image){
            $path=public_path($supplier->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $supplier->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Supplier Deleted'
        ]);
    }
    public function detailSupplier($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $supplier=Supplier::with('warehouse','user')->find($id);
        }else{
            $supplier=Supplier::where('user_id',$user->id)->with('warehouse','user')->find($id);
        }
        if(!$supplier){
            return response()->json([
                'status'=>false,
                'message'=>'Not Found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Supplier Fetched',
            'supplier'=>$supplier
        ]);

    }
}
