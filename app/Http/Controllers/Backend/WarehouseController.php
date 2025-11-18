<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;

class WarehouseController extends Controller
{
    public function indexWarehouse(){
        $user=Auth::user();
        if ($user->role->has_full_access) {
            $warehouse = Warehouse::latest()->get();
        } else {
            $warehouse = Warehouse::where('user_id', $user->id)->latest()->get();
        }
        return view('dashboard-Pages.warehouse.warehouse-list',[
            'warehouse'=>$warehouse
        ]);
    }
    public function addWarehouse(Request $request){
        $request->validate([
            'warehouse_name'=>'required|string',
            'phone'=>'required',
            'country'=>'required|string',
            'state'=>'required|string',
            'city'=>'required|string',
            'address'=>'required|string',
            'description'=>'required|string',
            'manager_name'=>'nullable|string'
        ]);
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
        return redirect()->back()->with('success','Warehouse Added Successfully!');
    }
    public function updateWarehouse(Request $request){
        $warehouse=Warehouse::find($request->id);
        $request->validate([
            'warehouse_name'=>'required|string',
            'phone'=>'required',
            'country'=>'required|string',
            'state'=>'required|string',
            'city'=>'required|string',
            'address'=>'required|string',
            'description'=>'required|string',
            'manager_name'=>'nullable|string'
        ]);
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
        return redirect()->back()->with('success','Warehouse Updated Successfully!');
    }
    public function detailWarehouse($id){
        $warehouse=Warehouse::find($id);
        return view('dashboard-Pages.warehouse.view-details-warehouse',[
            'warehouse'=>$warehouse
        ]);
    }
    public function deleteWarehouse($id){
        $warehouse=Warehouse::find($id);
        $warehouse->delete();
        return redirect()->back();
    }
}

