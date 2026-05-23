<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nim' => ['required', 'string', 'max:20', 'unique:users'],
            'jurusan' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Generate dummy IPK between 2.50 and 4.00
        $dummyIpks = [2.75, 2.85, 2.90, 3.00, 3.10, 3.25, 3.40, 3.50, 3.65, 3.75, 3.80, 3.85, 3.90, 3.95];
        $ipk = $dummyIpks[array_rand($dummyIpks)];

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
            'semester' => rand(1, 8),
            'ipk' => $ipk,
        ]);

        Auth::login($user);

        return redirect('/mahasiswa/dashboard')
            ->with('toast', ['type' => 'success', 'message' => 'Registrasi berhasil! Selamat datang di ScholarHub.']);
    }
}
