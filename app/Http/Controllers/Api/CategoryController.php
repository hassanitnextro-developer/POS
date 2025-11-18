<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    public function addCategory(Request $request){
        $validator=Validator::make($request->all(),[
            'category'=>'required|string|max:255',
            'slug'=>'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $category=new Category();
        $category->user_id=Auth::user()->id;
        $category->category=$request->category;
        $category->slug=$request->slug;
        $category->save();
        if(!$category){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong',
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Category Added',
            'category'=>$category

        ]);
    }
    public function indexCategory(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $category=Category::with('user')->latest()->get();
        }else{
            $category=Category::where('user_id',$user->id)->with('user')->latest()->get();
        }
        if(!$category){
            return response()->json([
                'status'=>false,
                "message"=>"Error In Fetching"
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Category Fetched Successfully',
            'category'=>$category
        ]);
    }
    public function editCategory($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $category=Category::find($id);
        }else{
            $category=Category::where('user_id',$user->id)->find($id);
        }
        if(!$category){
            return response()->json([
                'status'=>false,
                'message'=>'Category not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"$category->id is fetched",
            'category'=>$category
        ]);
    }
    public function updateCategory(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $category=Category::find($id);
        }else{
            $category=Category::where('user_id',$user->id)->find($id);
        }
        if(!$category){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong',
            ]);
        }
        $validator=Validator::make($request->all(),[
            'category'=>'required|string|max:255',
            'slug'=>'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $category->user_id=Auth::user()->id;
        $category->category=$request->category;
        $category->slug=$request->slug;
        $category->save();
        return response()->json([
            'status'=>true,
            'message'=>'Category Updates',
            'category'=>$category

        ]);
    }
    public function deleteCategory($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $category=Category::find($id);
        }else{
            $category=Category::where('user_id',$user->id)->find($id);
        }
        if(!$category){
            return response()->json([
                'status'=>false,
                'Message'=>"Not Found"
            ]);
        }
        $category->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Category Deleted'
        ]);
    }
    // brands
    public function addBrand(Request $request){
        $validator=Validator::make($request->all(),[
            'brand_name'=>'required|string|max:1000',
            'brand_logo'=>'nullable|image'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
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
        if(!$brand){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Brand Created Successfuly',
            'brand'=>$brand
        ]);

    }
    public function indexBrand(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $brand=Brand::with('user')->latest()->get();
        }else{
            $brand=Brand::where('user_id',$user->id)->with('user')->latest()->get();
        }
        if(!$brand){
            return response()->json([
                'status'=>false,
                'message'=>'Wrong Something'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'All Brand Fetched Successfuly',
            'Brand'=>$brand
        ]);
    }
    public function editBrand($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $brand=Brand::find($id);
        }else{
            $brand=Brand::where('user_id',$user->id)->find($id);
        }
        if(!$brand){
            return response()->json([
                'status'=>false,
                'message'=>'Brand not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"$brand->id is fetched",
            'brand'=>$brand
        ]);
    }
    public function updateBrand(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $brand=Brand::find($id);
        }else{
            $brand=brand::where('user_id',$user->id)->find($id);
        }
        if(!$brand){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'brand_name'=>'required|string|max:1000',
            'brand_logo'=>'nullable|image'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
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
        return response()->json([
            'status'=>true,
            'message'=>'Brand Updated Successfuly',
            'brand'=>$brand
        ]);

    }
    public function deleteBrand($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $brand=Brand::find($id);
        }else{
            $brand=brand::where('user_id',$user->id)->find($id);
        }
        if(!$brand){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        if($brand->brand_logo){
            $path=public_path($brand->brand_logo);
            if(file_exists($path)){
                unlink($path);
            }
        }
        $brand->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Brand Deleted'
        ]);
    }

      // units
      public function addUnit(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:1000',
            'shortName'=>'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $unit=new Unit();
        $unit->user_id=Auth::user()->id;
        $unit->name=$request->name;
        $unit->shortName=$request->shortName;
        $unit->save();
        if(!$unit){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Unit Created Successfuly',
            'Units'=>$unit
        ]);
    }
    public function indexUnit(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $unit=Unit::with('user')->latest()->get();
        }else{
            $unit=Unit::where('user_id',$user->id)->with('user')->latest()->get();
        }
        if(!$unit){
            return response()->json([
                'status'=>false,
                'message'=>'Wrong Something'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'All Unit Fetched Successfuly',
            'Units'=>$unit
        ]);
    }
    public function editUnit($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $unit=Unit::find($id);
        }else{
            $unit=Unit::where('user_id',$user->id)->find($id);
        }
        if(!$unit){
            return response()->json([
                'status'=>false,
                'message'=>'Unit not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"$unit->id is fetched",
            'unit'=>$unit
        ]);
    }
    public function updateUnit(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $unit=Unit::find($id);
        }else{
            $unit=Unit::where('user_id',$user->id)->find($id);
        }
        if(!$unit){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:1000',
            'shortName'=>'required|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $unit->user_id=Auth::user()->id;
        $unit->name=$request->name;
        $unit->shortName=$request->shortName;
        $unit->save();
        return response()->json([
            'status'=>true,
            'message'=>'Unit Updated Successfuly',
            'Units'=>$unit
        ]);
    }
    public function deleteUnit($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $unit=Unit::find($id);
        }else{
            $unit=Unit::where('user_id',$user->id)->find($id);
        }
        if(!$unit){
            return response()->json([
                'status'=>false,
                'message'=>'Something wrong'
            ]);
        }
        $unit->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Unit Deleted Successfully!'
        ]);
    }

}
