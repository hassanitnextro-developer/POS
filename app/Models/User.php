<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable ,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fname',
        'lname',
        'image',
        'phone',
        'email',
        'password',
        'role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role(){
        return $this->belongsTo(Role::class,'role_id');
    }
    public function hasPermission($key)
    {
        return $this->role
            && $this->role->permissions->contains(function ($permission) use ($key) {
                return $permission->permission === $key || $permission->slug === $key;
            });
    }
    public function warehouses(){
        return $this->hasMany(Warehouse::class);
    }
    public function stores(){
        return $this->hasMany(Store::class);
    }
    public function categories(){
        return $this->hasMany(Category::class);
    }
    public function subcategories(){
        return $this->hasMany(SubCategory::class);
    }
    public function brands(){
        return $this->hasMany(Brand::class);
    }
    public function units(){
        return $this->hasMany(Unit::class);
    }
    public function suppliers(){
        return $this->hasMany(Supplier::class);
    }
    public function product_infos(){
        return $this->hasMany(ProductInfo::class);
    }
    public function warranties(){
        return $this->hasMany(Warranty::class);
    }
    public function expenses(){
        return $this->hasMany(Expense::class);
    }
    public function employees(){
        return $this->hasMany(Employee::class);
    }
    public function expenseCategories()
    {
    return $this->hasMany(ExpenseCategory::class);
    }
    public function customers(){
        return $this->hasMany(Customer::class);
    }
    public function transactions(){
        return $this->hasMany(Tran::class);
    }

}
