<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'active'];

    protected $casts = ['value' => 'float', 'active' => 'boolean'];

    public function discountFor(float $subtotal): float
    {
        return round($this->type === 'percent' ? $subtotal * $this->value / 100 : min($this->value, $subtotal), 2);
    }
}
