<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $fillable=[
        'expenseName','description','user_id'
    ];
    public function expenses(){
        return $this->hasMany(Expense::class,'expCat_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
