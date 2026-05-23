@extends('layouts.app')
@section('title', 'Daftar Beasiswa - ScholarHub')
@section('content')
<section class="gradient-hero text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-black mb-4 animate-fade-in-up">Program <span class="text-amber-300">Beasiswa</span></h1>
        <p class="text-indigo-200 max-w-2xl mx-auto">Temukan program beasiswa yang sesuai dengan prestasi dan minat Anda.</p>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 py-16">
    @if($scholarships->isEmpty())
    <div class="empty-state"><svg class="w-24 h-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><h3 class="text-xl font-bold text-gray-400">Belum ada program beasiswa</h3><p class="text-gray-400 mt-2">Program beasiswa akan segera tersedia.</p></div>
    @else
    <div class="grid md:grid-cols-2 gap-8">
        @foreach($scholarships as $s)
        <div class="card-hover overflow-hidden scroll-animate">
            <div class="h-2 {{ $s->type === 'akademik' ? 'bg-gradient-to-r from-indigo-500 to-blue-500' : 'bg-gradient-to-r from-amber-500 to-orange-500' }}"></div>
            <div class="p-8">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 {{ $s->type === 'akademik' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600' }} rounded-2xl flex items-center justify-center">
                            @if($s->type === 'akademik')<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>@else<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>@endif
                        </div>
                        <div><h3 class="text-xl font-bold text-gray-900">{{ $s->name }}</h3><span class="badge {{ $s->isOpen() ? 'badge-accepted' : 'badge-rejected' }}">{{ $s->isOpen() ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}</span></div>
                    </div>
                </div>
                <p class="text-gray-500 text-sm mb-6">{{ Str::limit($s->description, 150) }}</p>
                <div class="grid grid-cols-3 gap-3 mb-6 text-center">
                    <div class="bg-gray-50 rounded-xl p-3"><p class="text-lg font-bold text-gray-800">{{ $s->quota }}</p><p class="text-xs text-gray-500">Kuota</p></div>
                    <div class="bg-gray-50 rounded-xl p-3"><p class="text-lg font-bold text-gray-800">{{ $s->min_ipk }}</p><p class="text-xs text-gray-500">Min. IPK</p></div>
                    <div class="bg-gray-50 rounded-xl p-3"><p class="text-lg font-bold text-gray-800">{{ $s->applications_count ?? 0 }}</p><p class="text-xs text-gray-500">Pendaftar</p></div>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-400 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ $s->period_start->format('d M Y') }} - {{ $s->period_end->format('d M Y') }}</div>
                <a href="{{ route('scholarship.detail', $s->slug) }}" class="btn-primary w-full text-sm">Lihat Detail & Daftar →</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</section>
@endsection
