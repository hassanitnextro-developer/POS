<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable=[
        'product_info_id','image'
    ];
    public function productInfo()
    {
        return $this->belongsTo(ProductInfo::class);
    }
}
