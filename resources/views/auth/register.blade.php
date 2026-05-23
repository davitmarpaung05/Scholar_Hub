@extends('layouts.app')
@section('title', 'Daftar Akun - ScholarHub')
@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in-up">
            <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg></div>
            <h1 class="text-2xl font-black text-gray-900">Buat Akun Baru</h1>
            <p class="text-gray-500 text-sm mt-1">Daftar sebagai mahasiswa untuk mengajukan beasiswa</p>
        </div>
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 animate-fade-in-up delay-100">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4"><label class="form-label">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Nama lengkap Anda" required>@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div class="mb-4"><label class="form-label">NIM</label><input type="text" name="nim" value="{{ old('nim') }}" class="form-input" placeholder="Nomor Induk Mahasiswa" required>@error('nim')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div class="mb-4"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="nama@email.com" required>@error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div class="mb-4"><label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-input" required>
                        <option value="">Pilih Jurusan</option>
                        @foreach(['Teknik Informatika','Sistem Informasi','Teknik Elektro','Manajemen','Akuntansi','Ilmu Komunikasi','Hukum','Psikologi'] as $j)<option value="{{ $j }}" {{ old('jurusan') === $j ? 'selected' : '' }}>{{ $j }}</option>@endforeach
                    </select>@error('jurusan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4"><label class="form-label">Password</label><input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>@error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div class="mb-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required></div>
                <button type="submit" class="btn-primary w-full">Buat Akun</button>
            </form>
            <div class="mt-6 text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Masuk disini</a></div>
        </div>
    </div>
</section>
@endsection
