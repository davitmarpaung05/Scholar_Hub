@extends('layouts.admin')
@section('title', 'Kelola Beasiswa - ScholarHub')
@section('page-title', 'Kelola Beasiswa')
@section('breadcrumb', 'Admin / Kelola Beasiswa')
@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Total: {{ $scholarships->total() }} beasiswa</p>
    <a href="{{ route('admin.scholarships.create') }}" class="btn-primary text-sm"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Tambah Beasiswa</a>
</div>
<div class="card-hover overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-modern">
            <thead><tr><th>Nama</th><th>Tipe</th><th>Kuota</th><th>Min IPK</th><th>Periode</th><th>Status</th><th>Pendaftar</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($scholarships as $s)
                <tr>
                    <td class="font-semibold text-gray-800">{{ $s->name }}</td>
                    <td><span class="badge {{ $s->type === 'akademik' ? 'badge-processing' : 'badge-pending' }}">{{ ucfirst(str_replace('_','-',$s->type)) }}</span></td>
                    <td>{{ $s->quota }}</td>
                    <td>{{ $s->min_ipk }}</td>
                    <td class="text-sm text-gray-500">{{ $s->period_start->format('d/m/Y') }} - {{ $s->period_end->format('d/m/Y') }}</td>
                    <td><span class="badge {{ $s->is_active ? 'badge-accepted' : 'badge-rejected' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="font-semibold">{{ $s->applications_count }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.scholarships.edit', $s->id) }}" class="px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100">Edit</a>
                            <form method="POST" action="{{ route('admin.scholarships.destroy', $s->id) }}" id="del-s-{{ $s->id }}">@csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del-s-{{ $s->id }}','beasiswa ini')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $scholarships->links() }}</div>
</div>
@endsection
