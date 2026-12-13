<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        return User::where('is_admin', false)->withCount('orders')->latest()->get(['id', 'name', 'email', 'phone', 'created_at']);
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 403, 'Staff accounts cannot be deleted here.');
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
