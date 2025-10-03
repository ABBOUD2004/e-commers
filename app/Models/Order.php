<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'status',
        'address',
        'city',
        'zip',
        'shipping_method',
        'card_name',
        'card_number',
        'exp_date',
        'cvv'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id')
                    ->withPivot('quantity', 'price');
    }
    // In app/Models/Order.php
public function item()
{
    return $this->belongsTo(Product::class, 'product_id'); // or whatever the relationship should be
}
}
