<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CashierController extends Controller
{
    public function index()
    {
        $cashiers = User::where('role', 'cashier')->latest()->paginate(12);

        return view('owner.cashiers.index', compact('cashiers'));
    }

    public function create()
    {
        return view('owner.cashiers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => false];

        $cashier = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'cashier',
            'is_active' => $data['is_active'],
        ]);

        ActivityLogger::log('cashier.create', "Menambah kasir {$cashier->name}.", ['cashier_id' => $cashier->id]);

        return redirect()->route('owner.cashiers.index')->with('success', 'Kasir berhasil ditambahkan.');
    }

    public function edit(User $cashier)
    {
        abort_unless($cashier->role === 'cashier', 404);

        return view('owner.cashiers.edit', compact('cashier'));
    }

    public function update(Request $request, User $cashier)
    {
        abort_unless($cashier->role === 'cashier', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,'.$cashier->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => false];

        $cashier->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'is_active' => $data['is_active'],
        ]);

        if (! empty($data['password'])) {
            $cashier->password = Hash::make($data['password']);
        }

        $cashier->save();

        ActivityLogger::log('cashier.update', "Mengubah kasir {$cashier->name}.", ['cashier_id' => $cashier->id]);

        return redirect()->route('owner.cashiers.index')->with('success', 'Data kasir diperbarui.');
    }

    public function toggle(User $cashier)
    {
        abort_unless($cashier->role === 'cashier', 404);

        $cashier->update(['is_active' => ! $cashier->is_active]);
        ActivityLogger::log('cashier.toggle', "Mengubah status kasir {$cashier->name}.", ['cashier_id' => $cashier->id]);

        return back()->with('success', 'Status kasir diperbarui.');
    }
}
