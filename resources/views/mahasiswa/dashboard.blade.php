@extends('layouts.mahasiswa')
@section('title', 'Dashboard Mahasiswa - ScholarHub')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Mahasiswa / Dashboard')
@section('content')
<div class="mb-8 animate-fade-in-up">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
        <h2 class="text-2xl font-black mb-2">Selamat datang, {{ $user->name }}! 👋</h2>
        <p class="text-indigo-200">NIM: {{ $user->nim }} · {{ $user->jurusan }} · Semester {{ $user->semester }}</p>
        <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-white/20 rounded-xl"><span class="text-sm">IPK Anda:</span><span class="text-xl font-black">{{ number_format($ipk, 2) }}</span>
            @if($ipk >= 3.0)<span class="ml-2 px-2 py-0.5 bg-emerald-400/30 rounded text-xs">✓ Memenuhi syarat</span>@else<span class="ml-2 px-2 py-0.5 bg-red-400/30 rounded text-xs">✗ Belum memenuhi syarat</span>@endif
        </div>
    </div>
</div>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php $cards = [['l'=>'Total Pengajuan','v'=>$stats['total'],'c'=>'from-indigo-500 to-blue-500','i'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],['l'=>'Menunggu','v'=>$stats['pending'],'c'=>'from-amber-500 to-yellow-500','i'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],['l'=>'Diterima','v'=>$stats['accepted'],'c'=>'from-emerald-500 to-green-500','i'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],['l'=>'Ditolak','v'=>$stats['rejected'],'c'=>'from-red-500 to-rose-500','i'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z']] @endphp
    @foreach($cards as $i => $c)
    <div class="stat-card animate-fade-in-up" style="animation-delay:{{ $i*0.1 }}s">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-gradient-to-br {{ $c['c'] }} rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['i'] }}"/></svg></div>
        </div>
        <p class="text-2xl font-black text-gray-800">{{ $c['v'] }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $c['l'] }}</p>
    </div>
    @endforeach
</div>
<div class="grid lg:grid-cols-2 gap-6">
    <div class="card-hover p-6">
        <div class="flex items-center justify-between mb-4"><h3 class="font-bold text-gray-900">Pengajuan Terbaru</h3><a href="{{ route('mahasiswa.applications') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua</a></div>
        @if($applications->isEmpty())
        <div class="empty-state py-8"><svg class="w-16 h-16 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><p class="text-gray-400 text-sm">Belum ada pengajuan</p></div>
        @else
        <div class="space-y-3">
            @foreach($applications->take(3) as $app)
            <a href="{{ route('mahasiswa.applications.show', $app->id) }}" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-indigo-50 transition-colors">
                <div><p class="font-semibold text-sm text-gray-800">{{ $app->scholarship->name }}</p><p class="text-xs text-gray-500">{{ $app->created_at->format('d M Y') }}</p></div>
                <span class="badge badge-{{ $app->status_color }}">{{ $app->status_label }}</span>
            </a>
            @endforeach
        </div>
        @endif
    </div>
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('mahasiswa.apply') }}" class="flex items-center gap-4 p-4 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-colors">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></div>
                <div><p class="font-semibold text-sm text-gray-800">Daftar Beasiswa Baru</p><p class="text-xs text-gray-500">Ajukan pendaftaran beasiswa</p></div>
            </a>
            <a href="{{ route('mahasiswa.applications') }}" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <div class="w-10 h-10 bg-purple-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
                <div><p class="font-semibold text-sm text-gray-800">Riwayat Pengajuan</p><p class="text-xs text-gray-500">Lihat status pengajuan Anda</p></div>
            </a>
            <a href="{{ route('mahasiswa.profile') }}" class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                <div><p class="font-semibold text-sm text-gray-800">Profil Saya</p><p class="text-xs text-gray-500">Kelola informasi akun</p></div>
            </a>
        </div>
    </div>
</div>
@endsection
