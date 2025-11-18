<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $fillable=[
        'sub_name','description','category_id','image','slug','user_id'
    ];
    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
