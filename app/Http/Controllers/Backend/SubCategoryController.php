<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class SubCategoryController extends Controller
{
    public function indexSubCategory(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $category = Category::where('user_id', $admin->id)->latest()->get();

        }else{
            $category=Category::where('user_id',$user->id)->latest()->get();
        }
        if($user->role->has_full_access){
            $subCategory=SubCategory::latest()->with('category')->get();
        }else{
            $subCategory=SubCategory::where('user_id',$user->id)->with('category')->latest()->get();
        }
        return view('dashboard-Pages.sub-category.sub-categories-list',[
            'category'=>$category,
            'subCategory'=>$subCategory
        ]);
    }
    public function addSubCat(Request $request){
        $request->validate([
            'sub_name'=>'required|string',
            'slug'=>'required|string',
            'image'=>'nullable|image',
            'category_id'=>'required|exists:categories,id',
            'description'=>'required|string'
        ]);
        $subCategory=new SubCategory();
        $subCategory->user_id=Auth::user()->id;
        $subCategory->sub_name=$request->sub_name;
        $subCategory->description=$request->description;
        $subCategory->slug=$request->slug;
        $subCategory->category_id=$request->category_id;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/subCategory'),$imageName);
            $subCategory->image="upload/subCategory/".$imageName;
        }
        $subCategory->save();
        return redirect()->back()->with('success','SubCategory Added Successfully!');
    }
    public function updateSubCat(Request $request){
        $subCategory=SubCategory::find($request->id);
        $request->validate([
            'sub_name'=>'required|string',
            'slug'=>'required|string',
            'image'=>'nullable|image',
            'category_id'=>'required|exists:categories,id',
            'description'=>'required|string'
        ]);
        $subCategory->user_id=Auth::user()->id;
        $subCategory->sub_name=$request->sub_name;
        $subCategory->description=$request->description;
        $subCategory->slug=$request->slug;
        $subCategory->category_id=$request->category_id;
        if($request->hasFile('image')){
            if($subCategory->image){
                $path=public_path($subCategory->image);
                if(file_exists($path)){
                    unlink($path);
                }
            }
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/subCategory'),$imageName);
            $subCategory->image="upload/subCategory/".$imageName;
        }
        $subCategory->save();
        return redirect()->back()->with('success','SubCategory Updated Successfully!');
    }
    public function deleteSubCat($id){
        $subCategory=SubCategory::find($id);
        if($subCategory->image){
            $path=public_path($subCategory->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $subCategory->delete();
        return redirect()->back();
    }


}
