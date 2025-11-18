<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable=[
        "category","slug",'user_id','image'
    ];
    public function subCategories(){
        return $this->hasMany(SubCategory::class,'category_id');
    }
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
