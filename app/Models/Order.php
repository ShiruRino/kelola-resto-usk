<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'table_id',
        'customer_id',
        'user_id'
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class, 'order_id');
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'detail_orders');
    }
    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'order_id');
    }
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }
}
