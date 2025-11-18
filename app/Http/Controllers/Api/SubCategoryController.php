<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Category;
class SubCategoryController extends Controller
{
    public function addSubCategory(Request $request){
        $validator=Validator::make($request->all(),[
            'sub_name'=>'required|string',
            'slug'=>'required',
            'image'=>'nullable|image',
            'description'=>'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $subCategory=new SubCategory();
        $subCategory->user_id=Auth::user()->id;
        $subCategory->sub_name=$request->sub_name;
        $subCategory->slug=$request->slug;
        $subCategory->description=$request->description;
        $subCategory->category_id=$request->category_id;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/subCategory'),$imageName);
            $subCategory->image='upload/subCategory/'.$imageName;
        }
        $subCategory->save();
        if(!$subCategory){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong',
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'SubCategory Added',
            'subCategory'=>$subCategory
        ]);
    }
    public function categoryForSubCatForm()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();

            $categories = Category::where('user_id', $admin->id)->latest()->get();
        }else{
            $categories = Category::where('user_id', $user->id)->latest()->get();
        }

        return response()->json([
            'status' => true,
            'categories' => $categories
        ]);
    }
    public function indexSubCategory() {
        $user = Auth::user();

        if ($user->role->has_full_access) {
            $subCategory = SubCategory::latest()->with('category','user')->get();
        } else {
            $subCategory = SubCategory::where('user_id', $user->id)
                        ->latest()
                        ->with('category','user')
                        ->get();
        }

        if($subCategory->isEmpty()){
            return response()->json([
                'status' => false,
                'message' => 'Not Found',
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'SubCategory Fetched Successfully',
            'SubCategory' => $subCategory
        ]);
    }

    public function editSubCategory($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $subCategory=SubCategory::with('category')->find($id);
        }else{
            $subCategory=SubCategory::with('category')->where('user_id',$user->id)->find($id);
        }
        if(!$subCategory){
            return response()->json([
                "status"=>false,
                "message"=>"SubCategory not found",
            ]);
        }
        return response()->json([
            "status"=>true,
            "message"=>"$subCategory->id is fetched",
            "subCategory"=>$subCategory
        ]);
    }
    public function updateSubCategory(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $subCategory=SubCategory::find($id);
        }else{
            $subCategory=SubCategory::where('user_id',$user->id)->find($id);
        }

        if(!$subCategory){
            return response()->json([
                "status"=>false,
                "message"=>"SubCategory not found",
            ]);
        }
        $validator=Validator::make($request->all(),[
            'sub_name'=>'required|string',
            'slug'=>'required',
            'image'=>'nullable|image',
            'description'=>'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $subCategory->user_id=Auth::user()->id;
        $subCategory->sub_name=$request->sub_name;
        $subCategory->slug=$request->slug;
        $subCategory->description=$request->description;
        $subCategory->category_id=$request->category_id;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $imageName=uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/subCategory'),$imageName);
            $subCategory->image='upload/subCategory/'.$imageName;
        }
        $subCategory->save();
        if(!$subCategory){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong',
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'SubCategory Updated',
            'subCategory'=>$subCategory

        ]);
    }
    public function deleteSubCategory($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $subCategory=SubCategory::find($id);
        }else{
            $subCategory=SubCategory::where('user_id',$user->id)->find($id);
        }
        if(!$subCategory){
            return response()->json([
                "status"=>false,
                "message"=>"SubCategory not found",
            ]);
        }
        if($subCategory->image){
            $path=public_path($subCategory->image);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $subCategory->delete();
        return response()->json([
            'status'=>true,
            'message'=>'SubCategory Deleted Successfully!'
        ]);
    }
}
