<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable=[
        'warehouse_name','user_id','description','phone','country','city','address','state'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function suppliers(){
        return $this->hasMany(Supplier::class);
    }
    public function stores(){
        return $this->hasMany(Store::class);
    }
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
}

