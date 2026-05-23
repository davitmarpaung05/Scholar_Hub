@extends('layouts.mahasiswa')
@section('title', 'Detail Pengajuan - ScholarHub')
@section('page-title', 'Detail Pengajuan')
@section('breadcrumb', 'Mahasiswa / Riwayat / Detail')
@section('content')
<a href="{{ route('mahasiswa.applications') }}" class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:underline mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>Kembali</a>
<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
        <div class="card-hover p-6">
            <div class="flex items-center justify-between mb-6"><h3 class="text-lg font-bold text-gray-900">Informasi Pengajuan</h3><span class="badge badge-{{ $application->status_color }} text-sm">{{ $application->status_label }}</span></div>
            <div class="grid grid-cols-2 gap-4">
                <div><p class="text-xs text-gray-500 mb-1">Nama Lengkap</p><p class="font-semibold text-gray-800">{{ $application->full_name }}</p></div>
                <div><p class="text-xs text-gray-500 mb-1">Email</p><p class="font-semibold text-gray-800">{{ $application->email }}</p></div>
                <div><p class="text-xs text-gray-500 mb-1">Nomor HP</p><p class="font-semibold text-gray-800">{{ $application->phone }}</p></div>
                <div><p class="text-xs text-gray-500 mb-1">Semester</p><p class="font-semibold text-gray-800">{{ $application->semester }}</p></div>
                <div><p class="text-xs text-gray-500 mb-1">IPK</p><p class="font-semibold text-gray-800">{{ number_format($application->ipk, 2) }}</p></div>
                <div><p class="text-xs text-gray-500 mb-1">Tanggal Pengajuan</p><p class="font-semibold text-gray-800">{{ $application->created_at->format('d M Y, H:i') }}</p></div>
            </div>
        </div>
        @if($application->admin_notes)
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-3">Catatan Admin</h3>
            <div class="bg-{{ $application->status === 'accepted' ? 'emerald' : ($application->status === 'rejected' ? 'red' : 'blue') }}-50 rounded-xl p-4">
                <p class="text-sm text-gray-700">{{ $application->admin_notes }}</p>
                @if($application->reviewer)<p class="text-xs text-gray-500 mt-2">Direview oleh: {{ $application->reviewer->name }} · {{ $application->reviewed_at->format('d M Y, H:i') }}</p>@endif
            </div>
        </div>
        @endif
        @if($application->files->count())
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Berkas yang Diunggah</h3>
            @foreach($application->files as $file)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-3"><svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg><div><p class="text-sm font-semibold text-gray-800">{{ $file->file_name }}</p><p class="text-xs text-gray-500">{{ strtoupper($file->file_type) }} · {{ $file->formatted_size }}</p></div></div>
                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="text-sm text-indigo-600 hover:underline">Unduh</a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    <div>
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Beasiswa</h3>
            <div class="w-12 h-12 {{ $application->scholarship->type === 'akademik' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600' }} rounded-xl flex items-center justify-center mb-3">
                @if($application->scholarship->type === 'akademik')<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>@else<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>@endif
            </div>
            <h4 class="font-bold text-gray-900 mb-2">{{ $application->scholarship->name }}</h4>
            <p class="text-sm text-gray-500">{{ Str::limit($application->scholarship->description, 100) }}</p>
        </div>
        <div class="card-hover p-6 mt-6">
            <h3 class="font-bold text-gray-900 mb-4">Timeline Status</h3>
            <div class="space-y-4">
                <div class="flex items-start gap-3"><div class="w-3 h-3 bg-emerald-500 rounded-full mt-1.5 shrink-0"></div><div><p class="text-sm font-semibold text-gray-800">Diajukan</p><p class="text-xs text-gray-500">{{ $application->created_at->format('d M Y, H:i') }}</p></div></div>
                @if(in_array($application->status, ['processing','accepted','rejected']))
                <div class="flex items-start gap-3"><div class="w-3 h-3 bg-blue-500 rounded-full mt-1.5 shrink-0"></div><div><p class="text-sm font-semibold text-gray-800">Diproses</p><p class="text-xs text-gray-500">{{ $application->reviewed_at?->format('d M Y, H:i') }}</p></div></div>
                @endif
                @if($application->status === 'accepted')
                <div class="flex items-start gap-3"><div class="w-3 h-3 bg-emerald-500 rounded-full mt-1.5 shrink-0"></div><div><p class="text-sm font-semibold text-emerald-700">Diterima ✓</p></div></div>
                @elseif($application->status === 'rejected')
                <div class="flex items-start gap-3"><div class="w-3 h-3 bg-red-500 rounded-full mt-1.5 shrink-0"></div><div><p class="text-sm font-semibold text-red-700">Ditolak ✗</p></div></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
