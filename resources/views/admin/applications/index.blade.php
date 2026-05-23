@extends('layouts.admin')
@section('title', 'Data Pengajuan - ScholarHub')
@section('page-title', 'Data Pengajuan')
@section('breadcrumb', 'Admin / Data Pengajuan')
@section('content')
<div class="card-hover p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input !py-2" placeholder="Nama, email, atau NIM...">
        </div>
        <div class="w-44">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Status</label>
            <select name="status" class="form-input !py-2">
                <option value="">Semua</option>
                <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Belum Diverifikasi</option>
                <option value="processing" {{ request('status')==='processing'?'selected':'' }}>Diproses</option>
                <option value="accepted" {{ request('status')==='accepted'?'selected':'' }}>Diterima</option>
                <option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Ditolak</option>
            </select>
        </div>
        <div class="w-52">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Beasiswa</label>
            <select name="scholarship_id" class="form-input !py-2">
                <option value="">Semua</option>
                @foreach($scholarships as $s)<option value="{{ $s->id }}" {{ request('scholarship_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary !py-2 text-sm">Filter</button>
        <a href="{{ route('admin.applications.index') }}" class="btn-secondary !py-2 text-sm">Reset</a>
    </form>
</div>

<div class="card-hover overflow-hidden">
    @if($applications->isEmpty())
    <div class="empty-state py-16">
        <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <h3 class="text-lg font-bold text-gray-400">Tidak ada data pengajuan</h3>
        <p class="text-sm text-gray-400 mt-1">Coba ubah filter pencarian Anda.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="table-modern">
            <thead><tr><th>No</th><th>Nama / NIM</th><th>Beasiswa</th><th>IPK</th><th>Semester</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($applications as $i => $app)
                <tr>
                    <td class="text-sm">{{ $applications->firstItem() + $i }}</td>
                    <td><p class="font-semibold text-gray-800">{{ $app->full_name }}</p><p class="text-xs text-gray-500">{{ $app->user->nim ?? '-' }}</p></td>
                    <td class="text-sm">{{ Str::limit($app->scholarship->name, 25) }}</td>
                    <td><span class="font-semibold {{ $app->ipk >= 3.5 ? 'text-emerald-600' : 'text-gray-800' }}">{{ number_format($app->ipk, 2) }}</span></td>
                    <td class="text-sm">{{ $app->semester }}</td>
                    <td><span class="badge badge-{{ $app->status_color }}">{{ $app->status_label }}</span></td>
                    <td class="text-sm text-gray-500">{{ $app->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.applications.show', $app->id) }}" class="px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100">Detail</a>
                            @if($app->status === 'pending')
                            <form method="POST" action="{{ route('admin.applications.approve', $app->id) }}" class="inline">@csrf<button class="px-3 py-1.5 text-xs font-medium text-emerald-600 bg-emerald-50 rounded-lg hover:bg-emerald-100">✓</button></form>
                            <form method="POST" action="{{ route('admin.applications.reject', $app->id) }}" class="inline">@csrf<button class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">✗</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
