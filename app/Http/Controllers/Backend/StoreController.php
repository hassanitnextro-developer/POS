<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;
use App\Models\Warehouse;

class StoreController extends Controller
{
    public function indexStore(){
        $user=Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warehouse=Warehouse::where('user_id',$admin->id)->get();
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->get();
        }
        if($user->role->has_full_access){
            $store=Store::latest()->get();
        }else{
            $store=Store::where('user_id',$user->id)->latest()->get();
        }

        return view('dashboard-Pages.store.store-list',[
            'warehouses'=>$warehouse,
            'store'=>$store
        ]);
    }
    public function addStore(Request $request){
        $request->validate([
            'warehouse_id'=>"required|exists:warehouses,id",
            'store_name'=>'required|string',
            'phone'=>'required',
            'description'=>'nullable|string',
            'address'=>'required|string'
        ]);
        $store=new Store;
        $store->user_id=Auth::user()->id;
        $store->store_name=$request->store_name;
        $store->warehouse_id=$request->warehouse_id;
        $store->phone=$request->phone;
        $store->description=$request->description;
        $store->address=$request->address;
        $store->save();
        return redirect()->back()->with('success','Store Added Successfully!');
    }
    public function updateStore(Request $request){
        $store=Store::find($request->id);
        $request->validate([
            'warehouse_id'=>"required|exists:warehouses,id",
            'store_name'=>'required|string',
            'phone'=>'required',
            'description'=>'nullable|string',
            'address'=>'required|string'
        ]);
        $store->user_id=Auth::user()->id;
        $store->store_name=$request->store_name;
        $store->warehouse_id=$request->warehouse_id;
        $store->phone=$request->phone;
        $store->description=$request->description;
        $store->address=$request->address;
        $store->save();
        return redirect()->back()->with('success','Store Updated Successfully!');
    }
    public function deleteStore($id){
        $store=Store::find($id);
        $store->delete();
        return redirect()->back();
    }

}