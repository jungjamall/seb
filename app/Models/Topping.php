<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    protected $fillable = ['name', 'price', 'stock'];

    public function orderItems()
    {
        return $this->belongsToMany(OrderItem::class, 'order_item_topping')->withPivot('price');
    }
}
