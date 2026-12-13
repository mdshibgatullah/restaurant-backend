<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Setting;

class ShopController extends Controller
{
    public function index()
    {
        return [
            ...Setting::shop(),
            'tables' => DiningTable::orderBy('id')->get(['id', 'name']),
        ];
    }
}
