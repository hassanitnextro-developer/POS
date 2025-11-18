<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable=[
        'name','email','phone','image','city','country','address','description','user_id','warehouse_id'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function warehouse(){
        return $this->belongsTo(Warehouse::class);
    }
}
