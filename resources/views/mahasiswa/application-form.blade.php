@extends('layouts.mahasiswa')
@section('title', 'Daftar Beasiswa - ScholarHub')
@section('page-title', 'Form Pendaftaran Beasiswa')
@section('breadcrumb', 'Mahasiswa / Daftar Beasiswa')
@section('content')
@if($existingApp)
<div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-6 flex items-start gap-4">
    <svg class="w-6 h-6 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
    <div><p class="font-semibold text-amber-800">Anda memiliki pengajuan aktif</p><p class="text-sm text-amber-600 mt-1">Beasiswa: {{ $existingApp->scholarship->name }} — Status: {{ $existingApp->status_label }}</p></div>
</div>
@endif

<div class="card-hover p-8 animate-fade-in-up">
    {{-- IPK Info Box --}}
    <div class="mb-6 p-5 rounded-2xl border {{ $ipk >= 3.0 ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }}">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center {{ $ipk >= 3.0 ? 'bg-emerald-500' : 'bg-red-500' }} shadow-lg">
                @if($ipk >= 3.0)
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                @endif
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <h3 class="font-bold {{ $ipk >= 3.0 ? 'text-emerald-800' : 'text-red-800' }}">IPK Anda (Otomatis dari Sistem)</h3>
                    <span class="text-2xl font-black {{ $ipk >= 3.0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($ipk, 2) }}</span>
                </div>
                @if($ipk >= 3.0)
                <p class="text-sm text-emerald-600">✓ IPK Anda memenuhi syarat minimum (3.00). Silakan pilih beasiswa dan lengkapi formulir.</p>
                @else
                <p class="text-sm text-red-600">✗ IPK Anda <strong>{{ number_format($ipk, 2) }}</strong> tidak memenuhi syarat minimum <strong>3.00</strong>. Pilihan beasiswa, upload berkas, dan tombol simpan tidak aktif.</p>
                @endif
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('mahasiswa.apply.store') }}" enctype="multipart/form-data" id="scholarship-form">
        @csrf
        <div class="grid md:grid-cols-2 gap-6">
            <div><label class="form-label">Nama Lengkap</label><input type="text" name="full_name" value="{{ old('full_name', $user->name) }}" class="form-input" required>@error('full_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>@error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Nomor HP</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="08xxxxxxxxxx" required>@error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="form-label">Semester</label>
                <select name="semester" class="form-input" required>
                    <option value="">Pilih Semester</option>
                    @for($i = 1; $i <= 8; $i++)<option value="{{ $i }}" {{ old('semester', $user->semester) == $i ? 'selected' : '' }}>Semester {{ $i }}</option>@endfor
                </select>@error('semester')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div><label class="form-label">IPK (Otomatis dari Sistem)</label>
                <div class="form-input bg-gray-100 cursor-not-allowed font-bold {{ $ipk >= 3.0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($ipk, 2) }}</div>
            </div>
            <div><label class="form-label">Pilihan Beasiswa <span class="text-red-500">*</span></label>
                <select name="scholarship_id" id="scholarship-select" class="form-input" required {{ $ipk < 3.0 ? 'disabled' : '' }}>
                    <option value="">Pilih Beasiswa</option>
                    @foreach($scholarships as $s)<option value="{{ $s->id }}" {{ old('scholarship_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                </select>@error('scholarship_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                @if($ipk < 3.0)<p class="text-xs text-red-400 mt-1 italic">⚠ Tidak tersedia karena IPK belum memenuhi syarat</p>@endif
            </div>
        </div>
        <div class="mt-6">
            <label class="form-label">Upload Berkas Persyaratan <span class="text-red-500">*</span></label>
            <div class="relative border-2 border-dashed rounded-xl p-8 text-center transition-colors {{ $ipk < 3.0 ? 'border-gray-200 opacity-50 cursor-not-allowed' : 'border-gray-200 hover:border-indigo-400 cursor-pointer' }}" id="upload-area">
                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <p id="file-label" class="text-sm text-gray-500 mb-2">Klik atau drag file ke sini</p>
                <p class="text-xs text-gray-400">Format: PDF, JPG, PNG, ZIP · Maks. 5MB</p>
                <input type="file" name="berkas" id="berkas" accept=".pdf,.jpg,.jpeg,.png,.zip" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" {{ $ipk < 3.0 ? 'disabled' : '' }}>
            </div>
            {{-- File preview setelah dipilih --}}
            <div id="file-preview" class="hidden mt-3 p-3 bg-indigo-50 border border-indigo-200 rounded-xl flex items-center gap-3">
                <svg class="w-8 h-8 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <div class="flex-1 min-w-0">
                    <p id="preview-name" class="text-sm font-semibold text-gray-800 truncate"></p>
                    <p id="preview-size" class="text-xs text-gray-500"></p>
                </div>
                <button type="button" id="remove-file" class="text-red-500 hover:text-red-700 p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            @error('berkas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            @if($ipk < 3.0)<p class="text-xs text-red-400 mt-1 italic">⚠ Upload tidak tersedia karena IPK belum memenuhi syarat</p>@endif
        </div>
        <div class="flex gap-4 mt-8">
            <button type="submit" id="submit-btn" class="btn-primary flex-1" {{ $ipk < 3.0 ? 'disabled' : '' }}>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>Kirim Pendaftaran
            </button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ipk = {{ $ipk }};
    var fileInput = document.getElementById('berkas');
    var fileLabel = document.getElementById('file-label');
    var filePreview = document.getElementById('file-preview');
    var previewName = document.getElementById('preview-name');
    var previewSize = document.getElementById('preview-size');
    var removeFileBtn = document.getElementById('remove-file');
    var uploadArea = document.getElementById('upload-area');
    var scholarshipSelect = document.getElementById('scholarship-select');

    // Autofocus ke pilihan beasiswa jika IPK >= 3
    if (ipk >= 3.0 && scholarshipSelect) {
        scholarshipSelect.focus();
    }

    // File input handler
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                var file = this.files[0];
                var sizeMB = (file.size / 1024 / 1024).toFixed(2);
                previewName.textContent = file.name;
                previewSize.textContent = file.type.split('/')[1].toUpperCase() + ' · ' + sizeMB + ' MB';
                filePreview.classList.remove('hidden');
                uploadArea.classList.add('border-indigo-400', 'bg-indigo-50/50');
                fileLabel.textContent = 'File terpilih ✓';
                fileLabel.classList.add('text-indigo-600', 'font-semibold');
            }
        });
    }

    // Remove file handler
    if (removeFileBtn) {
        removeFileBtn.addEventListener('click', function() {
            fileInput.value = '';
            filePreview.classList.add('hidden');
            uploadArea.classList.remove('border-indigo-400', 'bg-indigo-50/50');
            fileLabel.textContent = 'Klik atau drag file ke sini';
            fileLabel.classList.remove('text-indigo-600', 'font-semibold');
        });
    }

    // Drag & drop visual feedback
    if (uploadArea && ipk >= 3.0) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('border-indigo-500', 'bg-indigo-50');
        });
        uploadArea.addEventListener('dragleave', function() {
            uploadArea.classList.remove('border-indigo-500', 'bg-indigo-50');
        });
        uploadArea.addEventListener('drop', function() {
            uploadArea.classList.remove('border-indigo-500', 'bg-indigo-50');
        });
    }
});
</script>
@endpush
