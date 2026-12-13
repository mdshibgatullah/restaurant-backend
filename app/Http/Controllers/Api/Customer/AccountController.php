<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($data);
        $user->forceFill(['phone' => $data['phone']])->save();

        return response()->json($this->session($user), 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|string', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->orWhere('phone', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Email, phone or password is incorrect.']);
        }

        return $this->session($user);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return [
            'user' => $user->only('id', 'name', 'email', 'phone'),
            'orders' => $user->hasMany(\App\Models\Order::class)->latest()->limit(50)->get(['id', 'code', 'status', 'type', 'total']),
        ];
    }

    private function session(User $user): array
    {
        return ['token' => $user->createToken('customer')->plainTextToken, 'user' => $user->only('id', 'name', 'email', 'phone')];
    }
}
