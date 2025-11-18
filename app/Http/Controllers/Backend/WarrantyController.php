<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warranty;
use Illuminate\Support\Facades\Auth;
class WarrantyController extends Controller
{
    public function indexWarranty(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warranty=Warranty::latest()->get();
        }else{
            $warranty=Warranty::where('user_id',$user->id)->latest()->get();
        }

        return view('dashboard-Pages.warrinties.warranty',[
            'warranty'=>$warranty
        ]);
    }
    public function addWarranty(Request $request){
        $request->validate([
            "warranty_name"=>"required|string",
            "duration"=>"required|string",
            "description"=>"nullable|string"
        ]);
        $warranty=new Warranty();
        $warranty->user_id=Auth::user()->id;
        $warranty->warranty_name=$request->warranty_name;
        $warranty->duration=$request->duration;
        $warranty->description=$request->description;
        $warranty->save();
        return redirect()->back()->with('success','Warranty Added Successfully!');
    }
    public function updateWarranty(Request $request){
        $warranty=Warranty::find($request->id);
        $request->validate([
            "warranty_name"=>"required|string",
            "duration"=>"required|string",
            "description"=>"nullable|string"
        ]);
        $warranty->user_id=Auth::user();
        $warranty->warranty_name=$request->warranty_name;
        $warranty->duration=$request->duration;
        $warranty->description=$request->description;
        $warranty->save();
        return redirect()->back()->with('success','Warranty Updated Successfully!');
    }
    public function deleteWarranty($id){
        $warranty=Warranty::find($id);
        $warranty->delete();
        return redirect()->back();
    }

}
