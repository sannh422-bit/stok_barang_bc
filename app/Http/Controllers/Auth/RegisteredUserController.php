<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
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
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        // Maksimal 3 akun User.
        if (User::where('role', 'user')->count() >= 3) {
            return redirect()->route('login')
                ->with('error', 'Pendaftaran ditutup karena jumlah akun User sudah mencapai batas maksimal.');
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Periksa batas maksimal akun User.
        if (User::where('role', 'user')->count() >= 3) {
            return redirect()->route('login')
                ->with('error', 'Pendaftaran gagal. Jumlah akun User sudah mencapai batas maksimal.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // Semua pendaftar otomatis menjadi User.
        // Role tidak boleh ditentukan dari input formulir.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
