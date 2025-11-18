<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceAndStock extends Model
{
    protected $fillable=[
        'product_info_id','price','quantity','quantity_alert','discount_type','discount_value','tax_type','color'
    ];
    public function productInfo()
    {
        return $this->belongsTo(ProductInfo::class);
    }

}
