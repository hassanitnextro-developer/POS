<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class ExpenseController extends Controller
{
    public function expenseCategory(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $expCat = ExpenseCategory::with('user')->latest()->get();
        }else{
            $expCat = ExpenseCategory::where('user_id', $user->id)->latest()->get();
        }
        return view('dashboard-Pages.expenses.expense-category',compact('expCat'));
    }
    public function addExpCat(Request $request){
        $request->validate([
            'expenseName'=>'required|string',
            'description'=>'required|string'
        ]);
        $expCat=new ExpenseCategory;
        $expCat->user_id=Auth::user()->id;
        $expCat->expenseName=$request->expenseName;
        $expCat->description=$request->description;
        $expCat->save();
        return redirect()->back()->with('success','Expense Category Added');
    }
    public function updateExpCat(Request $request){
        $expCat=ExpenseCategory::find($request->id);
        $request->validate([
            'expenseName'=>'required|string',
            'description'=>'required|string'
        ]);
        $expCat->user_id=Auth::user()->id;
        $expCat->expenseName=$request->expenseName;
        $expCat->description=$request->description;
        $expCat->save();
        return redirect()->back()->with('success','Expense Category Updated');
    }
    public function deleteExpCat($id){
        $expCat=ExpenseCategory::find($id);
        $expCat->delete();
        return redirect()->back();
    }
    public function expenseList(){
        $user=Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $expCat = ExpenseCategory::where('user_id', $admin->id)->latest()->get();
        }else{
            $expCat = ExpenseCategory::where('user_id', $user->id)->latest()->get();
        }
        if($user->role->has_full_access){
            $expense=Expense::latest()->get();
        }else{
            $expense=Expense::where('user_id',$user->id)->latest()->get();
        }
        return view('dashboard-Pages.expenses.expense-list',[
            'expense'=>$expense,
            'expCat'=>$expCat
        ]);
    }
    public function addExp(Request $request)
    {
        $request->validate([
            "expCat_id"=> "required|exists:expense_categories,id",
            "amount"      => "required|integer",
            "description" => "required|string",
            "expnFor"     => "required|string",
            "date"        => "required|date",
        ]);

        $expense = new Expense();
        $expense->user_id=Auth::user()->id;
        $expense->expCat_id   = $request->expCat_id;
        $expense->description = $request->description;
        $expense->date        = $request->date;
        $expense->amount      = $request->amount;
        $expense->expnFor     = $request->expnFor;
        $expense->save();
        return redirect()->back()->with('success', 'Expense Added Successfully!');
    }
    public function updateExp(Request $request)
    {
        $expense=Expense::findOrFail($request->id);
        $request->validate([
            "expCat_id"=> "required|exists:expense_categories,id",
            "amount"      => "required|integer",
            "description" => "required|string",
            "expnFor"     => "required|string",
            "date"        => "required|date",
        ]);
        $expense->user_id=Auth::user()->id;
        $expense->expCat_id   = $request->expCat_id;
        $expense->description = $request->description;
        $expense->date        = $request->date;
        $expense->amount      = $request->amount;
        $expense->expnFor     = $request->expnFor;
        $expense->save();
        return redirect()->back()->with('success', 'Expense Updated Successfully!');
    }
    public function deleteExp($id){
        $expense=Expense::findOrFail($id);
        $expense->delete();
        return redirect()->back();
    }
}
