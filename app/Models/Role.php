<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $casts = [
        'has_full_access' => 'boolean',
    ];
    protected $fillable=[
        'role','has_full_access'
    ];
    public function users(){
        return $this->hasMany(User::class,'role_id');
    }
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_has_permissions');
    }
}
