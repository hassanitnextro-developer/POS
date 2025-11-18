<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable=[
        "brand_name","brand_logo",'user_id'
    ];
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
