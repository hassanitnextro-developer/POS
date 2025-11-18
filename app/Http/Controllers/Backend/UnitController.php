<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
    public function indexUnit(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $unit=Unit::latest()->get();
        }else{
            $unit=Unit::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.units.units-list',[
            'unit'=>$unit
        ]);
    }
    public function addUnit(Request $request){
        $request->validate([
            "name"=>"required|string",
            "shortName"=>"required|string"
        ]);
        $unit=new Unit();
        $unit->user_id=Auth::user()->id;
        $unit->name=$request->name;
        $unit->shortName=$request->shortName;
        $unit->save();
        return redirect()->back()->with('success','Unit Added Successfully!');
    }
    public function updateUnit(Request $request){
        $unit=Unit::find($request->id);
        $request->validate([
            "name"=>"required|string",
            "shortName"=>"required|string"
        ]);
        $unit->user_id=Auth::user()->id;
        $unit->name=$request->name;
        $unit->shortName=$request->shortName;
        $unit->save();
        return redirect()->back()->with('success','Unit Updated Successfully!');
    }
    public function deleteUnit($id){
        $unit=Unit::find($id);
        $unit->delete();
        return redirect()->back();
    }

}
