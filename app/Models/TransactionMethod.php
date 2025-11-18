<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionMethod extends Model
{
    protected $fillable=[
        'transaction_id','method','amount','reference'
    ];
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

}
