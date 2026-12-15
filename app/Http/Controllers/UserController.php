<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna aktif.
     */
    public function index()
    {
        $users = User::orderBy('id', 'asc')->get();

        $jumlahUser = User::where('role', 'user')->count();

        return view('users.index', compact('users', 'jumlahUser'));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Maksimal hanya 3 akun User aktif.
        if (
            $validated['role'] === 'user' &&
            User::where('role', 'user')->count() >= 3
        ) {
            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Jumlah akun User sudah mencapai batas maksimal 3 akun.');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun ' . ucfirst($validated['role']) . ' berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Mencegah Admin mengubah role akunnya sendiri.
        if (
            $user->id === auth()->id() &&
            $user->role === 'admin' &&
            $validated['role'] !== 'admin'
        ) {
            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Anda tidak dapat mengubah role akun sendiri menjadi User.');
        }

        // Memastikan selalu ada minimal satu Admin aktif.
        if (
            $user->role === 'admin' &&
            $validated['role'] === 'user' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Tidak dapat mengubah role Admin terakhir menjadi User.');
        }

        // Maksimal hanya 3 akun User aktif.
        if (
            $validated['role'] === 'user' &&
            $user->role !== 'user' &&
            User::where('role', 'user')->count() >= 3
        ) {
            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Jumlah akun User sudah mencapai batas maksimal 3 akun.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Memindahkan pengguna ke Sampah.
     */
    public function destroy(User $user)
    {
        // Akun Admin tidak boleh dihapus.
        if ($user->role === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin tidak dapat dihapus.');
        }

        // Pengguna tidak boleh menghapus akunnya sendiri.
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun User berhasil dipindahkan ke Sampah.');
    }
}
