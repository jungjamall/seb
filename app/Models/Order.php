<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'dining_table_id',
        'order_type',
        'customer_name',
        'total_price',
        'payment_status',
        'order_status',
        'handled_by',
    ];

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
