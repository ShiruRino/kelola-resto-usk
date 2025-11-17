<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price'
    ];
    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class, 'product_id');
    }
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders');
    }
}
