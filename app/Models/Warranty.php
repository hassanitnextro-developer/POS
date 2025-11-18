<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    protected $fillable=[
        'warranty_name','duration','description','user_id'
    ];
    public function productCustoms() {
        return $this->hasMany(ProductCustom::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

}
