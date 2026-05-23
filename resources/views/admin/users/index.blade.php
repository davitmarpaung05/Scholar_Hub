@extends('layouts.admin')
@section('title', 'Kelola User - ScholarHub')
@section('page-title', 'Kelola User')
@section('breadcrumb', 'Admin / Kelola User')
@section('content')
<div class="card-hover p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input !py-2" placeholder="Nama, email, atau NIM...">
        </div>
        <div class="w-44">
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Role</label>
            <select name="role" class="form-input !py-2">
                <option value="">Semua</option>
                <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
                <option value="mahasiswa" {{ request('role')==='mahasiswa'?'selected':'' }}>Mahasiswa</option>
            </select>
        </div>
        <button type="submit" class="btn-primary !py-2 text-sm">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary !py-2 text-sm">Reset</a>
    </form>
</div>

<div class="card-hover overflow-hidden">
    @if($users->isEmpty())
    <div class="empty-state py-16">
        <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        <h3 class="text-lg font-bold text-gray-400">Tidak ada user ditemukan</h3>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="table-modern">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>NIM</th><th>Jurusan</th><th>IPK</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($users as $i => $u)
                <tr>
                    <td class="text-sm">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br {{ $u->isAdmin() ? 'from-emerald-400 to-teal-500' : 'from-indigo-400 to-purple-500' }} rounded-lg flex items-center justify-center text-white text-sm font-bold">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                            <span class="font-semibold text-gray-800">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td class="text-sm text-gray-600">{{ $u->email }}</td>
                    <td class="text-sm">{{ $u->nim ?? '-' }}</td>
                    <td class="text-sm">{{ $u->jurusan ?? '-' }}</td>
                    <td class="text-sm font-semibold">{{ $u->ipk ? number_format($u->ipk, 2) : '-' }}</td>
                    <td><span class="badge {{ $u->isAdmin() ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-indigo-100 text-indigo-700 border border-indigo-200' }}">{{ ucfirst($u->role) }}</span></td>
                    <td class="text-sm text-gray-500">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        @if(!$u->isAdmin())
                        <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" id="del-u-{{ $u->id }}">@csrf @method('DELETE')
                            <button type="button" onclick="confirmDelete('del-u-{{ $u->id }}','user {{ $u->name }}')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">Hapus</button>
                        </form>
                        @else
                        <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
