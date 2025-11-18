<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable=[
        'user_id', 'fname','lname','image','country','city','state','email','phone','postal','address'
        ];
        public function user(){
            return $this->belongsTo(User::class);
        }
}
