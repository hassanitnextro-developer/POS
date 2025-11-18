<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;;

class ExpenseController extends Controller
{
    public function expenseCategory(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $expCat = ExpenseCategory::where('user_id', $admin->id)->latest()->get();
        }else{
            $expCat = ExpenseCategory::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status'=>true,
            'message'=>'Expense Category Fetched Successfully!',
            'Data'=>$expCat
        ]);
    }
    public function addExpCat(Request $request){
        $validator = Validator::make($request->all(), [
            'expenseName' => 'required|string',
            'description' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $expCat=new ExpenseCategory;
        $expCat->user_id=Auth::user()->id;
        $expCat->expenseName=$request->expenseName;
        $expCat->description=$request->description;
        $expCat->save();
        return response()->json([
            'status'=>true,
            'message'=>'Expense Category Added',
            'Data'=>$expCat
        ]);
    }
    public function editExpCat($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expCat=ExpenseCategory::find($id);
        }else{
            $expCat=ExpenseCategory::where('user_id',$user->id)->find($id);
        }
        if(!$expCat){
            return response()->json([
                'status'=>false,
                'error'=>'Does not exist'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'Expense Category Fetched Successfully!',
            'Data'=>$expCat
        ]);
    }
    public function updateExpCat(Request $request,$id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expCat=ExpenseCategory::find($id);
        }else{
            $expCat=ExpenseCategory::where('user_id',$user->id)->find($id);
        }
        if(!$expCat){
            return response()->json([
                'status'=>false,
                'error'=>'Does not exist'
            ]);
        }
        $validator = Validator::make($request->all(), [
            'expenseName' => 'required|string',
            'description' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $expCat->user_id=Auth::user()->id;
        $expCat->expenseName=$request->expenseName;
        $expCat->description=$request->description;
        $expCat->save();
        return response()->json([
            'status'=>true,
            'message'=>'Expense Category Updated',
            'Data'=>$expCat
        ]);
    }
    public function deleteExpCat($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expCat=ExpenseCategory::find($id);
        }else{
            $expCat=ExpenseCategory::where('user_id',$user->id)->find($id);
        }
        if(!$expCat){
            return response()->json([
                'status'=>false,
                'error'=>'Does not exist'
            ]);
        }
        $expCat->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Deleted Successfully!'
        ]);
    }

    // expenses
    public function expenseList(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expense=Expense::with('user','expenseCategories')->latest()->get();
        }else{
            $expense=Expense::where('user_id',$user->id)->with('user','expenseCategories')->latest()->get();
        }
        if(!$expense){
            return response()->json([
                'status'=>false,
                'error'=>'Does not exist'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>'All Expense Fetched Successfully',
            'data'=>$expense
        ]);
    }
    public function categoryExpList()
    {
        $user = Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $expCat = ExpenseCategory::where('user_id', $admin->id)->latest()->get();
        }else{
            $expCat = ExpenseCategory::where('user_id', $user->id)->latest()->get();
        }
        if(!$expCat){
            return response()->json([
                'status'=>false,
                'error'=>'Does not exist'
            ]);
        }
        return response()->json([
            'status' => true,
            'message'=>'Expense Categories fetched',
            'data' => $expCat
        ]);
    }
    public function addExpense(Request $request)
    {
        $validator=Validator::make($request->all(),[
            "expCat_id"=> "required|exists:expense_categories,id",
            "amount"      => "required|integer",
            "description" => "required|string",
            "expnFor"     => "required|string",
            "date"        => "required|date",
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $expense = new Expense();
        $expense->user_id=Auth::user()->id;
        $expense->expCat_id   = $request->expCat_id;
        $expense->description = $request->description;
        $expense->date        = $request->date;
        $expense->amount      = $request->amount;
        $expense->expnFor     = $request->expnFor;
        $expense->save();
        return response()->json([
            'status'=>true,
            'message'=>'Expense Added Successfully',
            'expense'=>$expense
        ]);
    }
    public function editExpense($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expense=Expense::with('expenseCategories')->find($id);
        }else{
            $expense=Expense::with('expenseCategories`')->where('user_id',$user->id)->find($id);
        }
        if(!$expense){
            return response()->json([
                'status'=>false,
                'message'=>'Expense not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"Expense is fetched",
            'expense'=>$expense
        ]);
    }
    public function updateExpense(Request $request,$id)
    {
        $user=Auth::user();
        if($user->role->has_full_access){
            $expense=Expense::find($id);
        }else{
            $expense=Expense::where('user_id',$user->id)->find($id);
        }
        if(!$expense){
            return response()->json([
                'status'=>false,
                'message'=>'Expense not found'
            ]);
        }
        $validator=Validator::make($request->all(),[
            "expCat_id"=> "required|exists:expense_categories,id",
            "amount"      => "required|integer",
            "description" => "required|string",
            "expnFor"     => "required|string",
            "date"        => "required|date",
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }
        $expense->user_id=Auth::user()->id;
        $expense->expCat_id   = $request->expCat_id;
        $expense->description = $request->description;
        $expense->date        = $request->date;
        $expense->amount      = $request->amount;
        $expense->expnFor     = $request->expnFor;
        $expense->save();
        return response()->json([
            'status'=>true,
            'message'=>"Successfully Updated",
            'expense'=>$expense
        ]);

    }
    public function deleteExpense($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $expense=Expense::find($id);
        }else{
            $expense=Expense::where('user_id',$user->id)->find($id);
        }
        if(!$expense){
            return response()->json([
                'status'=>false,
                'message'=>'Expense not found'
            ]);
        }
        $expense->delete();
        return response()->json([
            'status'=>true,
            'message'=>'Deleted Successfuly!'
        ]);
    }
}
