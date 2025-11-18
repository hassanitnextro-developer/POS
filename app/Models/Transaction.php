<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'user_id',
        'customer_id',
        'subtotal',
        'discount',
        'tax',
        'shipping',
        'grand_total',
        'status'
    ];

    // ✅ Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        // Default value for walk-in customers
        return $this->belongsTo(Customer::class)->withDefault([
            'name' => 'Walk-in Customer',
        ]);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function methods()
    {
        return $this->hasMany(TransactionMethod::class); // Fixed spelling
    }

    // ✅ Auto subtotal recalculation
    public function recalculateTotals()
    {
        $subtotal = $this->items()->sum('subtotal');
        $grandTotal = ($subtotal - $this->discount) + $this->tax + $this->shipping;

        $this->update([
            'subtotal' => $subtotal,
            'grand_total' => $grandTotal,
        ]);
    }
}
