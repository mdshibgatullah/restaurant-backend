<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        return Coupon::orderBy('code')->get();
    }

    public function store(Request $request)
    {
        return response()->json(Coupon::create($this->data($request)), 201);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->data($request, $coupon));

        return $coupon;
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return response()->noContent();
    }

    private function data(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:30', 'unique:coupons,code'.($coupon ? ','.$coupon->id : '')],
            'type' => 'required|in:percent,fixed',
            'value' => ['required', 'numeric', 'min:0.01', $request->input('type') === 'percent' ? 'max:100' : 'max:100000'],
            'active' => 'nullable|boolean',
        ]);
        $data['code'] = strtoupper($data['code']);
        $data['active'] = $request->boolean('active', true);

        return $data;
    }
}
