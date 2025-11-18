<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductInfo extends Model
{
    protected $fillable=[
       'user_id','warehouse_id','store_id','pName','slug','sku','category_id','subcategory_id','brand_id','unit_id','selling_type','description','barcodeNumber','item_code'
    ];
    public function warehouse(){
        return $this->belongsTo(Warehouse::class);
    }
    public function store(){
        return $this->belongsTo(Store::class);
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function subcategory(){
        return $this->belongsTo(SubCategory::class);
    }
    public function brand(){
        return $this->belongsTo(Brand::class);
    }
    public function unit(){
        return $this->belongsTo(Unit::class);
    }
    public function price_and_stock(){
        return $this->hasOne(PriceAndStock::class);
    }
    public function productImages()
{
    return $this->hasMany(ProductImage::class, 'product_info_id');
}

    public function productCustom() {
        return $this->hasOne(ProductCustom::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }


}
