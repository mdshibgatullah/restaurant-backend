<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:30',
            'reserved_at' => 'required|date|after:now',
            'note' => 'nullable|string|max:500',
        ]);

        return response()->json(Reservation::create($data), 201);
    }
}
