<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'order_id',
        'total',
        'paid'
    ];
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
