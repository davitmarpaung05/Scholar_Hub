@extends('layouts.app')
@section('title', $scholarship->name . ' - ScholarHub')
@section('content')
<section class="gradient-hero text-white py-16">
    <div class="max-w-5xl mx-auto px-4">
        <a href="{{ route('scholarships') }}" class="inline-flex items-center gap-2 text-indigo-300 hover:text-white mb-6 text-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>Kembali ke Daftar</a>
        <div class="flex items-center gap-4 mb-4">
            <div class="w-16 h-16 {{ $scholarship->type === 'akademik' ? 'bg-indigo-500/30' : 'bg-amber-500/30' }} rounded-2xl flex items-center justify-center">
                @if($scholarship->type === 'akademik')<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>@else<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>@endif
            </div>
            <div><h1 class="text-3xl font-black">{{ $scholarship->name }}</h1><span class="badge {{ $scholarship->isOpen() ? 'badge-accepted' : 'badge-rejected' }}">{{ $scholarship->isOpen() ? 'Pendaftaran Dibuka' : 'Ditutup' }}</span></div>
        </div>
    </div>
</section>
<section class="max-w-5xl mx-auto px-4 -mt-8">
    <div class="grid md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card text-center"><p class="text-2xl font-black text-indigo-600">{{ $scholarship->quota }}</p><p class="text-xs text-gray-500">Kuota</p></div>
        <div class="stat-card text-center"><p class="text-2xl font-black text-indigo-600">{{ $scholarship->min_ipk }}</p><p class="text-xs text-gray-500">Min. IPK</p></div>
        <div class="stat-card text-center"><p class="text-2xl font-black text-emerald-600">{{ $scholarship->remainingQuota() }}</p><p class="text-xs text-gray-500">Sisa Kuota</p></div>
        <div class="stat-card text-center"><p class="text-2xl font-black text-purple-600">{{ $scholarship->acceptedCount() }}</p><p class="text-xs text-gray-500">Diterima</p></div>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-2 space-y-6">
            <div class="card-hover p-8"><h3 class="text-lg font-bold text-gray-900 mb-4">Deskripsi</h3><p class="text-gray-600 leading-relaxed">{{ $scholarship->description }}</p></div>
            <div class="card-hover p-8"><h3 class="text-lg font-bold text-gray-900 mb-4">Persyaratan</h3><ul class="space-y-2">@foreach(explode("\n", $scholarship->requirements) as $r)<li class="flex items-start gap-3 text-gray-600 text-sm"><svg class="w-5 h-5 text-indigo-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $r }}</li>@endforeach</ul></div>
            <div class="card-hover p-8"><h3 class="text-lg font-bold text-gray-900 mb-4">Benefit</h3><ul class="space-y-2">@foreach(explode("\n", $scholarship->benefits) as $b)<li class="flex items-start gap-3 text-gray-600 text-sm"><svg class="w-5 h-5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>{{ $b }}</li>@endforeach</ul></div>
        </div>
        <div class="space-y-6">
            <div class="card-hover p-6"><h4 class="font-bold text-gray-900 mb-3">Periode Pendaftaran</h4><div class="space-y-3"><div class="flex justify-between text-sm"><span class="text-gray-500">Mulai</span><span class="font-semibold text-gray-800">{{ $scholarship->period_start->format('d M Y') }}</span></div><div class="flex justify-between text-sm"><span class="text-gray-500">Berakhir</span><span class="font-semibold text-gray-800">{{ $scholarship->period_end->format('d M Y') }}</span></div></div></div>
            <div class="card-hover p-6"><h4 class="font-bold text-gray-900 mb-3">Tipe Beasiswa</h4><p class="text-sm text-gray-600">{{ $scholarship->type === 'akademik' ? 'Prestasi Akademik' : 'Prestasi Non-Akademik' }}</p></div>
            @auth
                @if(Auth::user()->isMahasiswa())
                <a href="{{ route('mahasiswa.apply') }}" class="btn-primary w-full">Daftar Beasiswa Ini</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-primary w-full">Login untuk Mendaftar</a>
            @endauth
        </div>
    </div>
</section>
@endsection
