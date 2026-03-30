<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:30',
            'date_of_birth' => 'nullable|date|before:today',
            'gender'        => 'nullable|in:male,female,non_binary,prefer_not',
            'password'      => 'required|string|min:8|confirmed',
            'terms'         => 'accepted',
        ]);

        $user = User::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender'        => $data['gender'] ?? null,
            'password'      => Hash::make($data['password']),
            'role'          => 'client',
            'is_active'     => true, // set to false if you want admin approval first
        ]);

        Auth::login($user);

        return redirect()->route('client.dashboard')
            ->with('success', "Welcome to Googaa Health, {$user->name}! Your account is ready.");
    }
}
