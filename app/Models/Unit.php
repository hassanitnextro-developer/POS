<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable=[
        'name','shortName','user_id'
    ];
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
