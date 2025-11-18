<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warranty;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class WarrantyController extends Controller
{
    public function indexWarranty(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warranty=Warranty::with('user')->latest()->get();
        }else{
            $warranty=Warranty::where('user_id',$user->id)->with('user')->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'Data Fetched Successfuly',
            'All Warranties'=>$warranty
        ],200);
    }
    public function addWarranty(Request $request){
        $validator=Validator::make($request->all(),[
            "warranty_name"=>"required|string",
            "duration"=>"required|string",
            "description"=>"nullable|string"
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $warranty=new Warranty();
        $warranty->user_id=Auth::user()->id;
        $warranty->warranty_name=$request->warranty_name;
        $warranty->duration=$request->duration;
        $warranty->description=$request->description;
        $warranty->save();
        return response()->json([
            'status'=>true,
            'message'=>'Warranty Added',
            'Warranty'=>$warranty
        ]);
    }
    public function editWarranty($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warranty=Warranty::find($id);
        }else{
            $warranty=Warranty::where('user_id',$user->id)->find($id);
        }
        if (!$warranty) {
            return response()->json([
                'success' => false,
                'message' => 'Warranty not found.'
            ], 404);
        }
        return response()->json([
            'status'=>true,
            'message'=>"One Warranty is fetched",
            'warranty'=>$warranty
        ]);
    }
    public function updateWarranty(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warranty=Warranty::find($id);
        }else{
            $warranty=Warranty::where('user_id',$user->id)->find($id);
        }
        if (!$warranty) {
            return response()->json([
                'success' => false,
                'message' => 'Warranty not found.'
            ], 404);
        }
        $validator=Validator::make($request->all(),[
            "warranty_name"=>"required|string",
            "duration"=>"required|string",
            "description"=>"nullable|string"
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $warranty->user_id=Auth::user()->id;
        $warranty->warranty_name=$request->warranty_name;
        $warranty->duration=$request->duration;
        $warranty->description=$request->description;
        $warranty->save();
        return response()->json([
            'status'=>true,
            'message'=>'Warranty Updated',
            'Warranty'=>$warranty
        ]);
    }
    public function deleteWarranty($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $warranty=Warranty::find($id);
        }else{
            $warranty=Warranty::where('user_id',$user->id)->find($id);
        }
        if (!$warranty) {
            return response()->json([
                'success' => false,
                'message' => 'Warranty not found.'
            ], 404);
        }
        $warranty->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Warranty Deleted',
        ]);
    }
}
