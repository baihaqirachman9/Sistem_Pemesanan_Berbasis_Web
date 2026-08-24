<?php

namespace App\Http\Controllers;

use App\Models\CashierShift;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
    'login' => ['required', 'string'],
    'password' => ['required', 'string'],
    ]);

        $remember = $request->boolean('remember');

    $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL)
    ? 'email'
    : 'phone';

    if (! Auth::attempt([
    $field => $data['login'],
    'password' => $data['password'],
    'is_active' => true,
        ], $remember))
    {
    return back()
        ->withErrors([
            'login' => 'Email/No HP atau password tidak sesuai.'
        ])
        ->onlyInput('login');
}   

        $request->session()->regenerate();

        $user = $request->user();
        $user->update(['last_login_at' => now()]);

        if ($user->role === 'cashier') {
            CashierShift::firstOrCreate(
                ['user_id' => $user->id, 'ended_at' => null],
                ['started_at' => now()]
            );
        }

        ActivityLogger::log('login', "{$user->name} login sebagai {$user->role}.");

        return redirect()->intended($this->redirectFor($user));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => null,
            'phone' => $data['phone'],
            'address' => null,
            'role' => 'customer',
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log('register', "{$user->name} membuat akun pelanggan.");

        return redirect()->route('menu.index')->with('success', 'Akun berhasil dibuat. Selamat datang di Pempek86!');
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            ActivityLogger::log('logout', "{$user->name} logout.");

            if ($user->role === 'cashier') {
                CashierShift::where('user_id', $user->id)
                    ->whereNull('ended_at')
                    ->latest()
                    ->first()
                    ?->update(['ended_at' => now()]);
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda sudah logout.');
    }

    private function redirectFor(User $user): string
    {
        return match ($user->role) {
            'owner' => route('owner.dashboard'),
            'cashier' => route('cashier.dashboard'),
            default => route('menu.index'),
        };
    }
}
