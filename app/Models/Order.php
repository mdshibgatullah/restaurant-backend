<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'code', 'customer_name', 'phone', 'type', 'table_no', 'dining_table_id', 'address', 'note',
        'subtotal', 'delivery_fee', 'discount', 'coupon_code', 'payment_method', 'total', 'paid', 'status',
    ];

    protected $casts = ['total' => 'float', 'paid' => 'float', 'subtotal' => 'float', 'delivery_fee' => 'float', 'discount' => 'float'];

    protected $appends = ['due'];

    public function getDueAttribute(): float
    {
        return max(0, round($this->total - $this->paid, 2));
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function table()
    {
        return $this->belongsTo(DiningTable::class, 'dining_table_id');
    }
}
