<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Store;
use App\Models\Warehouse;

class StoreController extends Controller
{
    public function indexStore(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $store=Store::with('warehouse','user')->latest()->get();
        }else{
            $store=Store::where('user_id',$user->id)->with('warehouse','user')->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'All store fetched',
            'store'=>$store
        ]);
    }
    public function warehouseForStoreForm()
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
    public function addStore(Request $request){
        $validator=Validator::make($request->all(),[
            'warehouse_id'=>"required|exists:warehouses,id",
            'store_name'=>'required|string',
            'phone'=>'required',
            'description'=>'nullable|string',
            'address'=>'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $store=new Store;
        $store->user_id=Auth::user()->id;
        $store->store_name=$request->store_name;
        $store->warehouse_id=$request->warehouse_id;
        $store->phone=$request->phone;
        $store->description=$request->description;
        $store->address=$request->address;
        $store->save();
        return response()->json([
            'status'=>true,
            'message'=>'Store Added',
            'store'=>$store
        ]);
    }
    public function editStore($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $store=Store::with('warehouse')->find($id);
        }else{
            $store=Store::where('user_id',$user->id)->with('warehouse')->find($id);
        }
        if(!$store){
            return response()->json([
                'status'=>false,
                'message'=>'Store not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"Store is fetched",
            'store'=>$store
        ]);
    }
    public function updateStore(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $store=Store::find($id);
        }else{
            $store=Store::where('user_id',$user->id)->find($id);
        }
        if(!$store){
            return response()->json([
                'status'=>false,
                'message'=>'store not found'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'warehouse_id'=>"required|exists:warehouses,id",
            'store_name'=>'required|string',
            'phone'=>'required',
            'description'=>'nullable|string',
            'address'=>'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $store->user_id=Auth::user()->id;
        $store->store_name=$request->store_name;
        $store->warehouse_id=$request->warehouse_id;
        $store->phone=$request->phone;
        $store->description=$request->description;
        $store->address=$request->address;
        $store->save();
        return response()->json([
            'status'=>true,
            'message'=>'Store Updated Successfuly',
            'store'=>$store
        ]);

    }
    public function deleteStore($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $store=Store::find($id);
        }else{
            $store=Store::where('user_id',$user->id)->find($id);
        }
        if(!$store){
            return response()->json([
                'status'=>false,
                'message'=>'store not found'
            ]);
        }
        $store->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Store Deleted'
        ]);
    }
}
