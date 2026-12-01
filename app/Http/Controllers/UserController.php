<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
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
        // Maksimal 3 akun User.
        $jumlahUser = User::where('role', 'user')->count();

        if ($jumlahUser >= 3) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Jumlah akun User sudah mencapai batas maksimal 3 akun.');
        }

        return view('users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        // Pastikan jumlah User belum mencapai batas.
        $jumlahUser = User::where('role', 'user')->count();

        if ($jumlahUser >= 3) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Jumlah akun User sudah mencapai batas maksimal 3 akun.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),

            // Role selalu User, tidak mengambil dari input form.
            'role' => 'user',
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun User berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        // Admin tidak boleh diedit melalui Kelola Pengguna.
        if ($user->role === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin tidak dapat diedit melalui Kelola Pengguna.');
        }

        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $user)
    {
        // Admin tidak boleh diubah melalui Kelola Pengguna.
        if ($user->role === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin tidak dapat diubah melalui Kelola Pengguna.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Role tidak bisa diubah melalui form edit.
        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data User berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        // Akun Admin tidak boleh dihapus.
        if ($user->role === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Akun Admin tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun User berhasil dihapus.');
    }
}
