<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationFile;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === ADMIN ===
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@scholarhub.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // === BEASISWA ===
        $beasiswaAkademik = Scholarship::create([
            'name' => 'Beasiswa Prestasi Akademik',
            'slug' => 'beasiswa-prestasi-akademik',
            'type' => 'akademik',
            'description' => 'Beasiswa Prestasi Akademik diberikan kepada mahasiswa yang memiliki prestasi akademik luar biasa dengan IPK minimal 3.00. Program ini bertujuan untuk mendorong semangat belajar dan memberikan penghargaan kepada mahasiswa berprestasi. Beasiswa mencakup pembebasan biaya kuliah dan tunjangan buku selama satu semester.',
            'requirements' => "IPK minimal 3.00\nMahasiswa aktif semester 2-8\nTidak sedang menerima beasiswa lain\nSurat rekomendasi dari dosen pembimbing\nTranskrip nilai terbaru\nFoto copy KTM yang masih berlaku\nSurat pernyataan tidak menerima beasiswa lain",
            'benefits' => "Pembebasan biaya kuliah 100%\nTunjangan buku Rp 500.000/semester\nSertifikat penghargaan\nPrioritas magang di perusahaan mitra\nAkses ke program mentoring eksklusif",
            'quota' => 50,
            'min_ipk' => 3.00,
            'period_start' => '2026-01-01',
            'period_end' => '2026-12-31',
            'is_active' => true,
            'icon' => 'academic',
        ]);

        $beasiswaNonAkademik = Scholarship::create([
            'name' => 'Beasiswa Prestasi Non-Akademik',
            'slug' => 'beasiswa-prestasi-non-akademik',
            'type' => 'non_akademik',
            'description' => 'Beasiswa Prestasi Non-Akademik ditujukan bagi mahasiswa yang memiliki prestasi di bidang olahraga, seni, organisasi, atau kegiatan sosial. Program ini mengapresiasi kontribusi mahasiswa dalam mengharumkan nama kampus melalui aktivitas di luar akademik.',
            'requirements' => "IPK minimal 3.00\nMahasiswa aktif semester 2-8\nMemiliki sertifikat prestasi non-akademik\nSurat rekomendasi dari pembina kegiatan\nPortofolio kegiatan non-akademik\nFoto copy KTM yang masih berlaku\nBukti prestasi (piagam, medali, dll)",
            'benefits' => "Pembebasan biaya kuliah 50%\nTunjangan kegiatan Rp 750.000/semester\nSertifikat penghargaan\nFasilitas pelatihan khusus\nKesempatan mewakili kampus di event nasional",
            'quota' => 30,
            'min_ipk' => 3.00,
            'period_start' => '2026-01-01',
            'period_end' => '2026-12-31',
            'is_active' => true,
            'icon' => 'trophy',
        ]);

        // === MAHASISWA DEMO ===
        $demoStudent = User::create([
            'name' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@scholarhub.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '2021099',
            'ipk' => 3.40,
            'semester' => 5,
            'jurusan' => 'Teknik Informatika',
            'email_verified_at' => now(),
        ]);

        // === PENGHAPUSAN APLIKASI DUMMY ===
        // Tidak ada aplikasi/pengajuan awal yang di-seed, database bersih.
    }
}
