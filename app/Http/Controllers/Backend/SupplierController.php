<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Warehouse;


class SupplierController extends Controller
{
    public function listSupply(){
        $user=Auth::user();
        $warehouse=Auth::user()->warehouses()->latest()->get();
        if($user->role->has_full_access){
            $supplier=Supplier::latest()->get();
        }else{
            $supplier=Supplier::where('user_id',$user->id)->latest()->get();
        }

        return view('dashboard-Pages.supplier.listSuppliers',[
            'supplier'=>$supplier,
            'warehouses'=>$warehouse
        ]);
    }
    public function addSupply(Request $request){
        $request->validate([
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
        return redirect()->route('listSupply')->with('success', 'New Supplier Added Successfully!');
    }
    // ✅ Update supplier
    public function updateSupply(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers,email,' . $id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'required|string|max:600',
            'city' => 'required|string',
            'country' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);
        $supplier->user_id=Auth::user()->id;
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

        return redirect()->route('listSupply')->with(['success' => 'Supplier updated successfully!']);
    }
    public function deleteSupply($id){
        $supplier=Supplier::findOrFail($id);
        if($supplier->image){
            $path=public_path($supplier->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $supplier->delete();
        return redirect()->route('listSupply')->with(['success'=>'Supplier Deleted Successfully!']);
    }
    public function detailSupplier($id){
        $user=Auth::user();
        if($user->role->role==="admin"){
            $supplier=Supplier::find($id);
        }else{
            $supplier=Supplier::where('user_id',$user->id)->find($id);
        }
        return view('dashboard-Pages.supplier.detail-suplier',[
            'supplier'=>$supplier
        ]);
    }
}
