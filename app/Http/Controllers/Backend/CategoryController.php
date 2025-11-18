<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function categoryList(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $category=Category::latest()->get();
        }else{
            $category=Category::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.category.category-list',[
            'category'=>$category
        ]);
    }
    public function addCategory(Request $request){
        $request->validate([
            "category"=>"required|string",
            "slug"=>"required",
            'image'=>'nullable|image'
        ]);
        $category=new Category();
        $category->user_id=Auth::user()->id;
        $category->category=$request->category;
        $category->slug=$request->slug;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/category'),$imageName);
            $category->image="upload/category/".$imageName;
        }
        $category->save();
        return redirect()->back()->with('success','Category Added Successfully!');
    }
    public function updateCategory(Request $request){
        $category = Category::findOrFail($request->id);
        $request->validate([
            "category"=>"required|string",
            "slug"=>"required",
            'image'=>'nullable|image'
        ]);
        $category->user_id=Auth::user()->id;
        $category->category=$request->category;
        $category->slug=$request->slug;
        if($request->hasFile('image')){
            if($category->image){
                $path=public_path($category->image);
                if(file_exists($path)){
                    unlink($path);
                }
            }
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/category'),$imageName);
            $category->image="upload/category/".$imageName;
        }
        $category->save();
        return redirect()->back()->with('success','Category Updated Successfully!');
    }
    public function deleteCategory($id){
        $category=Category::find($id);
        $category->delete();
        return redirect()->back();
    }


}
