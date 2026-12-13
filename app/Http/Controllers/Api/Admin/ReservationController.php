<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        return Reservation::orderByDesc('reserved_at')->limit(100)->get();
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update($request->validate(['status' => 'required|in:pending,confirmed,cancelled']));

        return $reservation;
    }
}
