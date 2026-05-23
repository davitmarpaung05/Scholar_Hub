@extends('layouts.app')
@section('title', 'Login - ScholarHub')
@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in-up">
            <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-indigo-500/30">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
            </div>
            <h1 class="text-2xl font-black text-gray-900">Masuk ke ScholarHub</h1>
            <p class="text-gray-500 text-sm mt-1">Silakan login dengan akun Anda</p>
        </div>
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 animate-fade-in-up delay-100">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-5">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="nama@email.com" required autofocus>
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-5">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"> Ingat saya</label>
                </div>
                <button type="submit" class="btn-primary w-full">Masuk</button>
            </form>
            <div class="mt-6 text-center text-sm text-gray-500">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar sekarang</a></div>
            <div class="mt-6 p-4 bg-indigo-50 rounded-xl">
                <p class="text-xs font-semibold text-indigo-700 mb-2">Demo Akun:</p>
                <div class="text-xs text-indigo-600 space-y-1">
                    <p><strong>Admin:</strong> admin@scholarhub.ac.id / password</p>
                    <p><strong>Mahasiswa:</strong> mahasiswa@scholarhub.ac.id / password</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
