<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    public static function shop(): array
    {
        $saved = static::pluck('value', 'key');

        return [
            'delivery_charge' => (float) ($saved['delivery_charge'] ?? config('restaurant.delivery_charge')),
            'hotline' => $saved['hotline'] ?? '09697775391',
            'email' => $saved['email'] ?? 'info@surokkhait.com',
            'hours' => $saved['hours'] ?? '12 pm – 11 pm',
        ];
    }
}
