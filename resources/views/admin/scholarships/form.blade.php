@extends('layouts.admin')
@section('title', isset($scholarship) ? 'Edit Beasiswa' : 'Tambah Beasiswa')
@section('page-title', isset($scholarship) ? 'Edit Beasiswa' : 'Tambah Beasiswa')
@section('breadcrumb', 'Admin / Beasiswa / ' . (isset($scholarship) ? 'Edit' : 'Tambah'))
@section('content')
<div class="max-w-3xl">
    <div class="card-hover p-8">
        <form method="POST" action="{{ isset($scholarship) ? route('admin.scholarships.update', $scholarship->id) : route('admin.scholarships.store') }}">
            @csrf
            @if(isset($scholarship)) @method('PUT') @endif
            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2"><label class="form-label">Nama Beasiswa</label><input type="text" name="name" value="{{ old('name', $scholarship->name ?? '') }}" class="form-input" required>@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="form-label">Tipe</label><select name="type" class="form-input" required><option value="akademik" {{ old('type', $scholarship->type ?? '')=='akademik'?'selected':'' }}>Akademik</option><option value="non_akademik" {{ old('type', $scholarship->type ?? '')=='non_akademik'?'selected':'' }}>Non-Akademik</option></select></div>
                <div><label class="form-label">Kuota</label><input type="number" name="quota" value="{{ old('quota', $scholarship->quota ?? '') }}" class="form-input" min="1" required></div>
                <div><label class="form-label">IPK Minimum</label><input type="number" name="min_ipk" value="{{ old('min_ipk', $scholarship->min_ipk ?? '3.00') }}" class="form-input" step="0.01" min="0" max="4" required></div>
                <div><label class="form-label">Status</label><select name="is_active" class="form-input"><option value="1" {{ old('is_active', $scholarship->is_active ?? 1)?'selected':'' }}>Aktif</option><option value="0" {{ !old('is_active', $scholarship->is_active ?? 1)?'selected':'' }}>Nonaktif</option></select></div>
                <div><label class="form-label">Periode Mulai</label><input type="date" name="period_start" value="{{ old('period_start', isset($scholarship) ? $scholarship->period_start->format('Y-m-d') : '') }}" class="form-input" required></div>
                <div><label class="form-label">Periode Berakhir</label><input type="date" name="period_end" value="{{ old('period_end', isset($scholarship) ? $scholarship->period_end->format('Y-m-d') : '') }}" class="form-input" required></div>
                <div class="md:col-span-2"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-input" required>{{ old('description', $scholarship->description ?? '') }}</textarea></div>
                <div class="md:col-span-2"><label class="form-label">Persyaratan (satu per baris)</label><textarea name="requirements" rows="4" class="form-input" required>{{ old('requirements', $scholarship->requirements ?? '') }}</textarea></div>
                <div class="md:col-span-2"><label class="form-label">Benefit (satu per baris)</label><textarea name="benefits" rows="4" class="form-input" required>{{ old('benefits', $scholarship->benefits ?? '') }}</textarea></div>
            </div>
            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary">{{ isset($scholarship) ? 'Simpan Perubahan' : 'Tambah Beasiswa' }}</button>
                <a href="{{ route('admin.scholarships.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
