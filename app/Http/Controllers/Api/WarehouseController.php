<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Warehouse;
class WarehouseController extends Controller
{
    public function indexWarehouse(){
        $user=Auth::user();
        if ($user->role->has_full_access) {
            $warehouse = Warehouse::with('user')->latest()->get();
        } else {
            $warehouse = Warehouse::where('user_id', $user->id)->with('user')->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'Warehouses Fetched',
            'warehouses'=>$warehouse
        ]);
    }
    public function addWarehouse(Request $request){
        $validator=Validator::make($request->all(),[
            'warehouse_name'=>'required|string',
            'phone'=>'required',
            'country'=>'required|string',
            'state'=>'required|string',
            'city'=>'required|string',
            'address'=>'required|string',
            'description'=>'required|string',
            'manager_name'=>'nullable|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $warehouse=new Warehouse();
        $warehouse->user_id=Auth::id();
        $warehouse->warehouse_name=$request->warehouse_name;
        $warehouse->manager_name=$request->manager_name;
        $warehouse->phone=$request->phone;
        $warehouse->description=$request->description;
        $warehouse->country=$request->country;
        $warehouse->city=$request->city;
        $warehouse->state=$request->state;
        $warehouse->address=$request->address;
        $warehouse->save();
        return response()->json([
            'status'=>true,
            'message'=>'Warehouse Added',
            'warehouses'=>$warehouse
        ]);
    }
    public function editWarehouse($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warehouse=Warehouse::find($id);
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->find($id);
        }
        if(!$warehouse){
            return response()->json([
                'status'=>false,
                'message'=>'Warehouse not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"Warehouse is fetched",
            'warehouse'=>$warehouse
        ]);
    }
    public function updateWarehouse(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warehouse=Warehouse::find($id);
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->find($id);
        }
        if(!$warehouse){
            return response()->json([
                'status'=>false,
                'message'=>'Warehouse not found'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'warehouse_name'=>'required|string',
            'phone'=>'required',
            'country'=>'required|string',
            'state'=>'required|string',
            'city'=>'required|string',
            'address'=>'required|string',
            'description'=>'required|string',
            'manager_name'=>'nullable|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $warehouse->user_id=Auth::id();
        $warehouse->warehouse_name=$request->warehouse_name;
        $warehouse->manager_name=$request->manager_name;
        $warehouse->phone=$request->phone;
        $warehouse->description=$request->description;
        $warehouse->country=$request->country;
        $warehouse->city=$request->city;
        $warehouse->state=$request->state;
        $warehouse->address=$request->address;
        $warehouse->save();
        return response()->json([
            'status'=>true,
            'message'=>'Warehouse Updated',
            'warehouses'=>$warehouse
        ]);
    }
    public function detailWarehouse($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warehouse=Warehouse::with('user')->find($id);
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->find($id);
        }
        if(!$warehouse){
            return response()->json([
                'status'=>false,
                'message'=>'Warehouse not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Warehouse fetched details',
            'warehouse'=>$warehouse
        ]);
    }
    public function deleteWarehouse($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warehouse=Warehouse::find($id);
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->find($id);
        }
        if(!$warehouse){
            return response()->json([
                'status'=>false,
                'message'=>'Warehouse not found'
            ]);
        }
        $warehouse->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Warehouse Deleted'
        ]);
    }
}
