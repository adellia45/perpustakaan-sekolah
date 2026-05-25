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
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
{
    return view('auth.register');
}

public function store(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'nisn' => ['required', 'string', 'max:20', 'unique:users'],
        'kelas' => ['required', 'string', 'max:50'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $user = User::create([
        'name' => $request->name,
        'nisn' => $request->nisn,
        'kelas' => $request->kelas,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'siswa',
        'foto' => 'default.png',
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect()->route('siswa.dashboard');
}
}
