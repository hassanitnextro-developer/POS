<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role_has_permission extends Model
{
    protected $fillable=[
        'role_id','permission_id'
    ];
}
