<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCustom extends Model
{
    protected $fillable=[
        'product_info_id','warranty_id','manu_date','exp_date'
    ];
    public function product_info(){
        return $this->belongsTo(ProductInfo::class);
    }
    public function warranty() {
        return $this->belongsTo(Warranty::class);
    }

}
