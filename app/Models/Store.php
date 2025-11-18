<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable=[
        'store_name','description','user_id','warehouse_id','phone','address'
    ];
    public function warehouse(){
        return $this->belongsTo(Warehouse::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
}
