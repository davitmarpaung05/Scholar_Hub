@extends('layouts.mahasiswa')
@section('title', 'Riwayat Pengajuan - ScholarHub')
@section('page-title', 'Riwayat Pengajuan')
@section('breadcrumb', 'Mahasiswa / Riwayat Pengajuan')
@section('content')
<div class="card-hover p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Filter Status</label>
            <select name="status" class="form-input !py-2" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum Diverifikasi</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
    </form>
</div>

@if($applications->isEmpty())
<div class="card-hover">
    <div class="empty-state py-16">
        <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <h3 class="text-lg font-bold text-gray-400 mb-2">Belum Ada Pengajuan</h3>
        <p class="text-sm text-gray-400 mb-4">Anda belum mengajukan beasiswa apapun.</p>
        <a href="{{ route('mahasiswa.apply') }}" class="btn-primary text-sm">Daftar Beasiswa Sekarang</a>
    </div>
</div>
@else
<div class="space-y-4">
    @foreach($applications as $app)
    <div class="card-hover p-6 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 {{ $app->scholarship->type === 'akademik' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600' }} rounded-xl flex items-center justify-center">
                    @if($app->scholarship->type === 'akademik')<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>@else<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>@endif
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">{{ $app->scholarship->name }}</h4>
                    <p class="text-xs text-gray-500">Diajukan {{ $app->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge badge-{{ $app->status_color }}">{{ $app->status_label }}</span>
                <a href="{{ route('mahasiswa.applications.show', $app->id) }}" class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-colors">Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-6">{{ $applications->links() }}</div>
@endif
@endsection
