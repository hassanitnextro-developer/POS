<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable=[ "user_id","expCat_id","description","amount","date","expnFor"];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function expenseCategories()
{
    return $this->belongsTo(ExpenseCategory::class,'expCat_id');
}
}
