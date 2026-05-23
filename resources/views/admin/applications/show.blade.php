@extends('layouts.admin')
@section('title', 'Detail Pengajuan - ScholarHub')
@section('page-title', 'Detail Pengajuan')
@section('breadcrumb', 'Admin / Pengajuan / Detail')
@section('content')
<a href="{{ route('admin.applications.index') }}" class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:underline mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>Kembali</a>
<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
        <div class="card-hover p-6">
            <div class="flex items-center justify-between mb-6"><h3 class="text-lg font-bold text-gray-900">Data Pendaftar</h3><span class="badge badge-{{ $application->status_color }} text-sm px-4">{{ $application->status_label }}</span></div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-500 mb-1">Nama Lengkap</p><p class="font-semibold text-gray-800">{{ $application->full_name }}</p></div>
                <div><p class="text-gray-500 mb-1">NIM</p><p class="font-semibold text-gray-800">{{ $application->user->nim ?? '-' }}</p></div>
                <div><p class="text-gray-500 mb-1">Email</p><p class="font-semibold text-gray-800">{{ $application->email }}</p></div>
                <div><p class="text-gray-500 mb-1">No. HP</p><p class="font-semibold text-gray-800">{{ $application->phone }}</p></div>
                <div><p class="text-gray-500 mb-1">Jurusan</p><p class="font-semibold text-gray-800">{{ $application->user->jurusan ?? '-' }}</p></div>
                <div><p class="text-gray-500 mb-1">Semester</p><p class="font-semibold text-gray-800">{{ $application->semester }}</p></div>
                <div><p class="text-gray-500 mb-1">IPK</p><p class="font-bold text-lg {{ $application->ipk >= 3.5 ? 'text-emerald-600' : 'text-gray-800' }}">{{ number_format($application->ipk, 2) }}</p></div>
                <div><p class="text-gray-500 mb-1">Beasiswa</p><p class="font-semibold text-gray-800">{{ $application->scholarship->name }}</p></div>
            </div>
        </div>
        @if($application->files->count())
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Berkas Pendaftaran</h3>
            @foreach($application->files as $file)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl mb-2">
                <div class="flex items-center gap-3"><svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg><div><p class="text-sm font-semibold text-gray-800">{{ $file->file_name }}</p><p class="text-xs text-gray-500">{{ strtoupper($file->file_type) }} · {{ $file->formatted_size }}</p></div></div>
                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="text-sm text-indigo-600 hover:underline">Unduh</a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    <div class="space-y-6">
        <div class="card-hover p-6">
            <h3 class="font-bold text-gray-900 mb-4">Ubah Status</h3>
            <form method="POST" action="{{ route('admin.applications.updateStatus', $application->id) }}">@csrf @method('PUT')
                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="pending" {{ $application->status==='pending'?'selected':'' }}>Belum Diverifikasi</option>
                        <option value="processing" {{ $application->status==='processing'?'selected':'' }}>Diproses</option>
                        <option value="accepted" {{ $application->status==='accepted'?'selected':'' }}>Diterima</option>
                        <option value="rejected" {{ $application->status==='rejected'?'selected':'' }}>Ditolak</option>
                    </select>
                </div>
                <div class="mb-4"><label class="form-label">Catatan Admin</label><textarea name="admin_notes" rows="3" class="form-input" placeholder="Tambahkan catatan...">{{ $application->admin_notes }}</textarea></div>
                <button type="submit" class="btn-primary w-full text-sm">Simpan Perubahan</button>
            </form>
        </div>
        <div class="flex gap-3">
            @if($application->status !== 'accepted')
            <form method="POST" action="{{ route('admin.applications.approve', $application->id) }}" class="flex-1">@csrf<button class="btn-success w-full text-sm">✓ Terima</button></form>
            @endif
            @if($application->status !== 'rejected')
            <form method="POST" action="{{ route('admin.applications.reject', $application->id) }}" class="flex-1">@csrf<button class="btn-danger w-full text-sm">✗ Tolak</button></form>
            @endif
        </div>
        <form method="POST" action="{{ route('admin.applications.destroy', $application->id) }}" id="delete-form-{{ $application->id }}">@csrf @method('DELETE')
            <button type="button" onclick="confirmDelete('delete-form-{{ $application->id }}', 'pengajuan ini')" class="w-full px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 rounded-xl hover:bg-red-100 transition-colors">Hapus Pengajuan</button>
        </form>
        <div class="card-hover p-6">
            <h4 class="font-bold text-gray-900 mb-3">Info Waktu</h4>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Diajukan</span><span class="font-medium">{{ $application->created_at->format('d M Y H:i') }}</span></div>
                @if($application->reviewed_at)<div class="flex justify-between"><span class="text-gray-500">Direview</span><span class="font-medium">{{ $application->reviewed_at->format('d M Y H:i') }}</span></div>@endif
                @if($application->reviewer)<div class="flex justify-between"><span class="text-gray-500">Oleh</span><span class="font-medium">{{ $application->reviewer->name }}</span></div>@endif
            </div>
        </div>
    </div>
</div>
@endsection
