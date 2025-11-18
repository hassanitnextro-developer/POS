<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'permission',
        'slug'
    ];

    // 🔽 ye function yaha daal bhai
    public function getSlugAttribute($value)
    {
        return strtolower($value);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_has_permissions');
    }
}
