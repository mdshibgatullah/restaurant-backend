<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show()
    {
        return Setting::shop();
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'delivery_charge' => 'required|numeric|min:0|max:10000',
            'hotline' => 'required|string|max:30',
            'email' => 'required|email|max:120',
            'hours' => 'required|string|max:60',
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return Setting::shop();
    }
}
