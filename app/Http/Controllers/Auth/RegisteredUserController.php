<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:'.User::class],
            'kontak'   => ['required', 'string', 'max:25'],
            'alamat'   => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'        => $request->name,
            'username'    => Str::lower($request->username),
            'email'       => Str::lower($request->email),
            'password'    => Hash::make($request->password),
            'status_akun' => 'aktif',
        ]);

        // Otomatis assign role Pelanggan
        $user->assignRole('Pelanggan');

        // Otomatis buat data di tabel pelanggan (default tunai saja)
        Pelanggan::create([
            'id_pengguna'   => $user->id,
            'nama'          => $user->name,
            'kontak'        => $request->kontak,
            'alamat'        => $request->alamat,
            'status_kredit' => 'tidak',
            'batas_kredit'  => 0,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('katalog.index')->with('success', 'Akun berhasil dibuat! Selamat berbelanja di TokCer.');
    }
}
