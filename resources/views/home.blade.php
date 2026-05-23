@extends('layouts.app')
@section('title', 'ScholarHub - Sistem Beasiswa Kampus')
@section('content')
{{-- HERO --}}
<section class="relative gradient-hero text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10"><div class="absolute top-20 left-10 w-72 h-72 bg-purple-500 rounded-full blur-3xl"></div><div class="absolute bottom-10 right-10 w-96 h-96 bg-indigo-400 rounded-full blur-3xl"></div><div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-400 rounded-full blur-3xl opacity-30"></div></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-36">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur rounded-full text-sm mb-6 border border-white/20">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span> Pendaftaran Dibuka 2026
                </div>
                <h1 class="text-4xl lg:text-6xl font-black leading-tight mb-6">Raih <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-yellow-200">Beasiswa</span> Impianmu</h1>
                <p class="text-lg text-indigo-200 mb-8 leading-relaxed max-w-lg">Platform pendaftaran beasiswa kampus yang modern dan transparan. Daftar sekarang dan wujudkan masa depan pendidikanmu bersama ScholarHub.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('scholarships') }}" class="px-8 py-4 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50 transform hover:scale-105 transition-all shadow-xl">Lihat Beasiswa</a>
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-white/10 backdrop-blur text-white font-bold rounded-xl border border-white/30 hover:bg-white/20 transition-all">Daftar Sekarang →</a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center animate-float">
                <div class="relative">
                    <div class="w-80 h-80 bg-gradient-to-br from-indigo-400/30 to-purple-600/30 rounded-3xl backdrop-blur-xl border border-white/20 flex items-center justify-center">
                        <svg class="w-40 h-40 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422"/></svg>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-amber-400/90 rounded-2xl flex items-center justify-center shadow-xl animate-pulse-glow"><svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg></div>
                    <div class="absolute -bottom-6 -left-6 px-5 py-3 bg-white/90 backdrop-blur rounded-xl shadow-xl"><p class="text-sm font-bold text-indigo-700">{{ $stats['total_accepted'] }}+ Penerima</p><p class="text-xs text-gray-500">Mahasiswa berprestasi</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS BAR --}}
<section class="relative -mt-8 z-10 max-w-5xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 grid grid-cols-2 md:grid-cols-4 gap-8">
        @php $statItems = [
            ['value' => $stats['total_scholarships'], 'label' => 'Jenis Beasiswa', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z', 'color' => 'from-indigo-500 to-purple-500'],
            ['value' => $stats['total_applicants'], 'label' => 'Total Pendaftar', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'from-blue-500 to-cyan-500'],
            ['value' => $stats['total_accepted'], 'label' => 'Penerima Beasiswa', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'from-emerald-500 to-green-500'],
            ['value' => $stats['total_students'], 'label' => 'Mahasiswa Terdaftar', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color' => 'from-amber-500 to-orange-500'],
        ] @endphp
        @foreach($statItems as $stat)
        <div class="text-center group">
            <div class="w-12 h-12 mx-auto mb-3 bg-gradient-to-br {{ $stat['color'] }} rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg></div>
            <p class="text-3xl font-black gradient-text">{{ $stat['value'] }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ABOUT SECTION --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="text-center mb-16 scroll-animate">
        <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-3">Tentang ScholarHub</p>
        <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-4">Sistem Beasiswa Kampus <span class="gradient-text">Terintegrasi</span></h2>
        <p class="text-gray-500 max-w-2xl mx-auto leading-relaxed">ScholarHub hadir sebagai solusi digital untuk mempermudah proses pendaftaran dan seleksi beasiswa kampus secara transparan, efisien, dan akuntabel.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        @php $features = [['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z','title'=>'Transparan','desc'=>'Proses seleksi yang terbuka dan dapat dipantau secara real-time oleh mahasiswa.','color'=>'from-indigo-500 to-blue-600'],['icon'=>'M13 10V3L4 14h7v7l9-11h-7z','title'=>'Cepat & Efisien','desc'=>'Pendaftaran online yang mudah dan proses verifikasi yang cepat oleh admin kampus.','color'=>'from-amber-500 to-orange-600'],['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Terpercaya','desc'=>'Sistem yang aman dengan validasi data dan verifikasi dokumen yang ketat.','color'=>'from-emerald-500 to-green-600']] @endphp
        @foreach($features as $i => $f)
        <div class="card-hover p-8 scroll-animate group" style="animation-delay: {{ $i * 0.15 }}s">
            <div class="w-14 h-14 bg-gradient-to-br {{ $f['color'] }} rounded-2xl flex items-center justify-center mb-5 shadow-lg group-hover:scale-110 transition-transform"><svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/></svg></div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $f['title'] }}</h3>
            <p class="text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- LANGKAH PENDAFTARAN (HOW IT WORKS) --}}
<section class="bg-gradient-to-b from-gray-50 to-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-3">Langkah Pendaftaran</p>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900">Cara <span class="gradient-text">Mendaftar</span> Beasiswa</h2>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            @php $steps = [
                ['step'=>'1','title'=>'Buat Akun','desc'=>'Daftar akun mahasiswa dengan email kampus dan lengkapi data diri.','icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['step'=>'2','title'=>'Cek IPK','desc'=>'Sistem akan mengecek IPK Anda secara otomatis. IPK minimal 3.00 diperlukan.','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                ['step'=>'3','title'=>'Pilih & Upload','desc'=>'Pilih jenis beasiswa, isi formulir, dan upload berkas persyaratan.','icon'=>'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12'],
                ['step'=>'4','title'=>'Tunggu Hasil','desc'=>'Pantau status pendaftaran Anda melalui dashboard secara real-time.','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ] @endphp
            @foreach($steps as $i => $s)
            <div class="relative scroll-animate" style="animation-delay: {{ $i * 0.1 }}s">
                {{-- Connector line --}}
                @if($i < 3)
                <div class="hidden md:block absolute top-10 left-[calc(50%+2rem)] w-[calc(100%-4rem)] h-0.5 bg-gradient-to-r from-indigo-300 to-indigo-100"></div>
                @endif
                <div class="card-hover p-6 text-center relative z-10">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <span class="text-white font-black text-xl">{{ $s['step'] }}</span>
                    </div>
                    <h4 class="font-bold text-gray-900 mb-2 text-lg">{{ $s['title'] }}</h4>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $s['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- BEASISWA SECTION --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-3">Program Beasiswa</p>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900">Jenis-jenis <span class="gradient-text">Beasiswa</span></h2>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            @foreach($scholarships as $s)
            <div class="card-hover overflow-hidden scroll-animate group">
                <div class="h-2 {{ $s->type === 'akademik' ? 'bg-gradient-to-r from-indigo-500 to-blue-500' : 'bg-gradient-to-r from-amber-500 to-orange-500' }}"></div>
                <div class="p-8">
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-14 h-14 {{ $s->type === 'akademik' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600' }} rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            @if($s->type === 'akademik')<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                            @else<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>@endif
                        </div>
                        <div><h3 class="text-xl font-bold text-gray-900">{{ $s->name }}</h3><span class="badge {{ $s->type === 'akademik' ? 'badge-processing' : 'badge-pending' }}">{{ ucfirst(str_replace('_', '-', $s->type)) }}</span></div>
                    </div>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3">{{ $s->description }}</p>
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-gray-800">{{ $s->quota }}</p><p class="text-xs text-gray-500">Kuota</p></div>
                        <div class="bg-gray-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-gray-800">{{ $s->min_ipk }}</p><p class="text-xs text-gray-500">Min. IPK</p></div>
                        <div class="bg-gray-50 rounded-xl p-3 text-center"><p class="text-lg font-bold {{ $s->isOpen() ? 'text-emerald-600' : 'text-red-600' }}">{{ $s->isOpen() ? 'Buka' : 'Tutup' }}</p><p class="text-xs text-gray-500">Status</p></div>
                    </div>
                    <a href="{{ route('scholarship.detail', $s->slug) }}" class="btn-primary w-full text-sm">Lihat Detail →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PERSYARATAN --}}
<section class="bg-gradient-to-b from-indigo-50 to-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-3">Persyaratan</p>
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900">Syarat <span class="gradient-text">Pendaftaran</span></h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php $reqs = [['no'=>'01','title'=>'IPK Minimum 3.00','desc'=>'Memiliki indeks prestasi kumulatif minimal 3.00 dari skala 4.00','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],['no'=>'02','title'=>'Mahasiswa Aktif','desc'=>'Terdaftar sebagai mahasiswa aktif semester 2 sampai 8','icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],['no'=>'03','title'=>'Dokumen Lengkap','desc'=>'Melengkapi semua berkas persyaratan sesuai jenis beasiswa','icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],['no'=>'04','title'=>'Belum Menerima Beasiswa','desc'=>'Tidak sedang menerima beasiswa dari sumber lain','icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z']] @endphp
            @foreach($reqs as $i => $r)
            <div class="card-hover p-6 text-center scroll-animate group" style="animation-delay:{{ $i*0.1 }}s">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $r['icon'] }}"/></svg>
                </div>
                <div class="inline-flex items-center justify-center w-8 h-8 bg-indigo-600 text-white rounded-lg text-sm font-bold mb-3">{{ $r['no'] }}</div>
                <h4 class="font-bold text-gray-900 mb-2">{{ $r['title'] }}</h4>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $r['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <p class="text-sm font-bold text-indigo-600 uppercase tracking-widest mb-3">FAQ</p>
            <h2 class="text-3xl font-black text-gray-900">Pertanyaan <span class="gradient-text">Umum</span></h2>
        </div>
        @php $faqs = [['q'=>'Bagaimana cara mendaftar beasiswa?','a'=>'Buat akun di ScholarHub, login sebagai mahasiswa, lalu pilih beasiswa yang diinginkan dan lengkapi form pendaftaran. IPK Anda akan dicek otomatis oleh sistem.'],['q'=>'Bagaimana jika IPK saya di bawah 3.00?','a'=>'Jika IPK Anda di bawah 3.00, maka pilihan beasiswa, upload berkas, dan tombol simpan akan otomatis tidak aktif. Anda perlu meningkatkan IPK terlebih dahulu.'],['q'=>'Berapa lama proses verifikasi?','a'=>'Proses verifikasi biasanya memakan waktu 3-7 hari kerja setelah pengajuan diterima oleh admin.'],['q'=>'Apakah bisa mendaftar lebih dari satu beasiswa?','a'=>'Ya, mahasiswa dapat mendaftar ke beberapa jenis beasiswa selama memenuhi persyaratan masing-masing dan tidak memiliki pengajuan aktif untuk beasiswa yang sama.'],['q'=>'Dokumen apa saja yang diperlukan?','a'=>'Transkrip nilai, KTM, surat rekomendasi, dan dokumen pendukung lainnya sesuai jenis beasiswa. Format: PDF, JPG, PNG, atau ZIP. Maksimal ukuran file 5MB.']] @endphp
        <div class="space-y-4">
            @foreach($faqs as $i => $faq)
            <details class="group card-hover scroll-animate" style="animation-delay:{{ $i*0.05 }}s">
                <summary class="flex justify-between items-center p-6 cursor-pointer list-none">
                    <span class="font-semibold text-gray-800 pr-4">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <div class="px-6 pb-6 text-gray-500 text-sm leading-relaxed border-t border-gray-100 pt-4">{{ $faq['a'] }}</div>
            </details>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="gradient-hero py-24">
    <div class="max-w-4xl mx-auto px-4 text-center text-white scroll-animate">
        <div class="mb-6">
            <div class="w-16 h-16 mx-auto bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur mb-6"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg></div>
        </div>
        <h2 class="text-3xl lg:text-4xl font-black mb-4">Siap Meraih Beasiswa?</h2>
        <p class="text-indigo-200 mb-10 text-lg max-w-2xl mx-auto leading-relaxed">Jangan lewatkan kesempatan untuk mendapatkan beasiswa kampus. Daftar sekarang dan mulai perjalanan akademikmu!</p>
        <div class="flex justify-center gap-4 flex-wrap">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50 transition-all shadow-xl transform hover:scale-105">Daftar Sekarang</a>
            <a href="{{ route('scholarships') }}" class="px-8 py-4 bg-white/10 text-white font-bold rounded-xl border border-white/30 hover:bg-white/20 transition-all">Pelajari Lebih Lanjut</a>
        </div>
    </div>
</section>
@endsection
