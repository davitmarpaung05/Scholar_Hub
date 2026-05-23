@extends('layouts.mahasiswa')
@section('title', 'Profil - ScholarHub')
@section('page-title', 'Profil Saya')
@section('breadcrumb', 'Mahasiswa / Profil')
@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <div class="card-hover p-6 text-center">
        <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-white text-4xl font-black shadow-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
        <p class="text-sm text-gray-500">{{ $user->email }}</p>
        <div class="mt-4 space-y-2 text-left">
            <div class="flex justify-between py-2 border-b border-gray-100 text-sm"><span class="text-gray-500">NIM</span><span class="font-semibold text-gray-800">{{ $user->nim }}</span></div>
            <div class="flex justify-between py-2 border-b border-gray-100 text-sm"><span class="text-gray-500">Jurusan</span><span class="font-semibold text-gray-800">{{ $user->jurusan }}</span></div>
            <div class="flex justify-between py-2 border-b border-gray-100 text-sm"><span class="text-gray-500">Semester</span><span class="font-semibold text-gray-800">{{ $user->semester }}</span></div>
            <div class="flex justify-between py-2 text-sm"><span class="text-gray-500">IPK</span><span class="font-bold {{ $user->ipk >= 3.0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($user->ipk, 2) }}</span></div>
        </div>
    </div>
    <div class="md:col-span-2 space-y-6">
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Edit Profil</h3>
            <form method="POST" action="{{ route('mahasiswa.profile.update') }}">@csrf @method('PUT')
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="form-label">Nama Lengkap</label><input type="text" name="name" value="{{ $user->name }}" class="form-input" required></div>
                    <div><label class="form-label">Nomor HP</label><input type="text" name="phone" value="{{ $user->phone }}" class="form-input" placeholder="08xxxxxxxxxx"></div>
                </div>
                <button type="submit" class="btn-primary mt-4">Simpan Perubahan</button>
            </form>
        </div>
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Ubah Password</h3>
            <form method="POST" action="{{ route('mahasiswa.profile.password') }}">@csrf @method('PUT')
                <div class="space-y-4">
                    <div><label class="form-label">Password Saat Ini</label><input type="password" name="current_password" class="form-input" required>@error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="form-label">Password Baru</label><input type="password" name="password" class="form-input" required></div>
                    <div><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="form-input" required></div>
                </div>
                <button type="submit" class="btn-primary mt-4">Ubah Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
