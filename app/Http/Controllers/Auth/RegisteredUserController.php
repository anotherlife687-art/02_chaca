<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:siswa,guru',
            'guru_code' => 'nullable'
        ]);

// kode rahasia guru (contoh statis)
$kodeGuruAdmin = 'GURU-2026';

// jika daftar sebagai guru
if ($request->role === 'guru') {
    if ($request->guru_code !== $kodeGuruAdmin) {
        return back()->withErrors([
            'guru_code' => 'Kode rahasia guru tidak valid!'
        ])->withInput();
    }
}

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        event(new Registered($user));

        Auth::login($user);

if ($user->role === 'admin') {
    return redirect()->route('admin.dashboard');
} elseif ($user->role === 'guru') {
    return redirect()->route('guru.dashboard');
} else {
    return redirect()->route('siswa.dashboard');
}

    }
}