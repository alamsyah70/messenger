<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    public function create()
    {
        $branches = Branch::where('is_active', true)
            ->orderBy('nama_cabang')
            ->get();

        return view('auth.register', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:users,username',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('is_active', true),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'branch_id.required' => 'Silakan pilih cabang.',
            'branch_id.exists' => 'Cabang tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'branch_id' => $validated['branch_id'],
            'password' => Hash::make($validated['password']),
        ]);

        // Role register selalu Pegawai
        $pegawaiRole = Role::findByName('Pegawai', 'web');

        $user->assignRole($pegawaiRole);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('chat.index')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di ATK MDI Messenger!');
    }
}
