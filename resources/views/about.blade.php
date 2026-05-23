@extends('layouts.app')
@section('title', 'Tentang - ScholarHub')
@section('content')
<section class="gradient-hero text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-black mb-4 animate-fade-in-up">Tentang <span class="text-amber-300">ScholarHub</span></h1>
        <p class="text-indigo-200 max-w-2xl mx-auto animate-fade-in-up delay-100">Mengenal lebih dekat sistem pendaftaran beasiswa kampus yang modern dan terpercaya.</p>
    </div>
</section>
<section class="max-w-7xl mx-auto px-4 py-20">
    <div class="grid md:grid-cols-2 gap-16 items-center">
        <div class="scroll-animate">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-2">Tentang Kami</p>
            <h2 class="text-3xl font-black text-gray-900 mb-6">Membangun Masa Depan Melalui <span class="gradient-text">Pendidikan</span></h2>
            <p class="text-gray-500 leading-relaxed mb-4">ScholarHub adalah platform digital yang dikembangkan untuk memfasilitasi proses pendaftaran dan seleksi beasiswa kampus secara online. Sistem ini dirancang untuk memberikan kemudahan bagi mahasiswa dalam mengajukan beasiswa dan membantu pihak kampus dalam mengelola data pendaftar dengan efisien.</p>
            <p class="text-gray-500 leading-relaxed mb-6">Dengan ScholarHub, proses yang sebelumnya rumit dan memakan waktu kini dapat dilakukan secara digital, transparan, dan terukur. Setiap mahasiswa memiliki kesempatan yang sama untuk mendapatkan beasiswa berdasarkan prestasi dan kelayakan.</p>
            <div class="flex gap-4"><a href="{{ route('scholarships') }}" class="btn-primary">Lihat Beasiswa</a><a href="{{ route('register') }}" class="btn-secondary">Daftar Akun</a></div>
        </div>
        <div class="scroll-animate">
            <div class="grid grid-cols-2 gap-4">
                <div class="stat-card text-center"><p class="text-3xl font-black gradient-text">2+</p><p class="text-sm text-gray-500 mt-1">Program Beasiswa</p></div>
                <div class="stat-card text-center"><p class="text-3xl font-black gradient-text">80+</p><p class="text-sm text-gray-500 mt-1">Total Kuota</p></div>
                <div class="stat-card text-center"><p class="text-3xl font-black gradient-text">100%</p><p class="text-sm text-gray-500 mt-1">Transparan</p></div>
                <div class="stat-card text-center"><p class="text-3xl font-black gradient-text">24/7</p><p class="text-sm text-gray-500 mt-1">Akses Online</p></div>
            </div>
        </div>
    </div>
</section>
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-14"><h2 class="text-3xl font-black text-gray-900">Alur <span class="gradient-text">Pendaftaran</span></h2></div>
        <div class="grid md:grid-cols-4 gap-8">
            @php $steps = [['n'=>'1','t'=>'Buat Akun','d'=>'Daftarkan diri sebagai mahasiswa di platform ScholarHub.'],['n'=>'2','t'=>'Pilih Beasiswa','d'=>'Pilih program beasiswa yang sesuai dengan prestasi Anda.'],['n'=>'3','t'=>'Lengkapi Data','d'=>'Isi form pendaftaran dan upload berkas persyaratan.'],['n'=>'4','t'=>'Tunggu Hasil','d'=>'Admin akan memverifikasi dan memberikan keputusan.']] @endphp
            @foreach($steps as $step)
            <div class="text-center scroll-animate">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-white text-2xl font-black shadow-lg">{{ $step['n'] }}</div>
                <h4 class="font-bold text-gray-900 mb-2">{{ $step['t'] }}</h4>
                <p class="text-sm text-gray-500">{{ $step['d'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
