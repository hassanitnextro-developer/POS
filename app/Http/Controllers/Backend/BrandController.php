<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class BrandController extends Controller
{
    public function indexBrand(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $brand=Brand::latest()->get();
        }else{
            $brand=brand::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.brand.brand-list',[
            'brand'=>$brand
        ]);
    }
    public function addBrand(Request $request){
        $request->validate([
            'brand_name'=>"required|string",
            "brand_logo"=>"required|image"
        ]);
        $brand=new Brand();
        $brand->user_id=Auth::user()->id;
        $brand->brand_name=$request->brand_name;
        if($request->hasFile('brand_logo')){
            $image=$request->file('brand_logo');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/brand'),$imageName);
            $brand->brand_logo="upload/brand/".$imageName;
        }
        $brand->save();
        return redirect()->back()->with('success','Brand Added Successfully!');
    }
    public function updateBrand(Request $request){
        $brand=Brand::find($request->id);
        $request->validate([
            'brand_name'=>"required|string",
            "brand_logo"=>"required|image"
        ]);
        $brand->user_id=Auth::user()->id;
        $brand->brand_name=$request->brand_name;
        if($request->hasFile('brand_logo')){
            if($brand->brand_logo){
                $path=public_path($brand->brand_logo);
                if(file_exists($path)){
                    unlink($path);
                }
            }
            $image=$request->file('brand_logo');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/brand'),$imageName);
            $brand->brand_logo="upload/brand/".$imageName;
        }
        $brand->save();
        return redirect()->back()->with('success','Brand Updated Successfully!');
    }
    public function deleteBrand($id){
        $brand=Brand::find($id);
        if($brand->brand_logo){
            $path=public_path($brand->brand_logo);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $brand->delete();
        return redirect()->back();
    }

}
