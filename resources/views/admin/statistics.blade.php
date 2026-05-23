@extends('layouts.admin')
@section('title', 'Statistik - ScholarHub')
@section('page-title', 'Statistik & Laporan')
@section('breadcrumb', 'Admin / Statistik')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card text-center animate-fade-in-up">
        <p class="text-3xl font-black gradient-text">{{ $stats['total_applications'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Total Pengajuan</p>
    </div>
    <div class="stat-card text-center animate-fade-in-up delay-100">
        <p class="text-3xl font-black text-emerald-600">{{ $stats['accepted'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Diterima</p>
    </div>
    <div class="stat-card text-center animate-fade-in-up delay-200">
        <p class="text-3xl font-black text-red-600">{{ $stats['rejected'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Ditolak</p>
    </div>
    <div class="stat-card text-center animate-fade-in-up delay-300">
        <p class="text-3xl font-black text-blue-600">{{ $stats['total_students'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Total Mahasiswa</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Tren Pendaftaran Bulanan {{ now()->year }}</h3>
        <canvas id="monthlyChart" height="220"></canvas>
    </div>
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Distribusi IPK Pendaftar</h3>
        <canvas id="ipkChart" height="220"></canvas>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Perbandingan Beasiswa</h3>
        <canvas id="scholarshipChart" height="220"></canvas>
    </div>
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Rasio Penerimaan</h3>
        <canvas id="acceptanceChart" height="220"></canvas>
    </div>
</div>

<div class="card-hover p-6">
    <h3 class="font-bold text-gray-900 mb-4">Detail Per Beasiswa</h3>
    <div class="overflow-x-auto">
        <table class="table-modern">
            <thead><tr><th>Beasiswa</th><th>Total Pendaftar</th><th>Diterima</th><th>Kuota</th><th>Sisa Kuota</th><th>Tingkat Penerimaan</th></tr></thead>
            <tbody>
                @foreach($scholarshipStats as $ss)
                <tr>
                    <td class="font-semibold text-gray-800">{{ $ss->name }}</td>
                    <td>{{ $ss->applications_count }}</td>
                    <td><span class="font-semibold text-emerald-600">{{ $ss->accepted_count }}</span></td>
                    <td>{{ $ss->quota }}</td>
                    <td>{{ $ss->remainingQuota() }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2"><div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full" style="width:{{ $ss->applications_count > 0 ? round(($ss->accepted_count / $ss->applications_count) * 100) : 0 }}%"></div></div>
                            <span class="text-sm font-semibold text-gray-700">{{ $ss->applications_count > 0 ? round(($ss->accepted_count / $ss->applications_count) * 100) : 0 }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly trend - line chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {label: 'Total', data: @json($chartTotal), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 4},
                {label: 'Diterima', data: @json($chartAccepted), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 4},
                {label: 'Ditolak', data: @json($chartRejected), borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.1)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 4}
            ]
        },
        options: {responsive: true, plugins: {legend: {position: 'bottom'}}, scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}}
    });

    // IPK Distribution - bar chart
    var ipkData = @json($ipkRanges);
    new Chart(document.getElementById('ipkChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(ipkData),
            datasets: [{label: 'Jumlah Pendaftar', data: Object.values(ipkData), backgroundColor: ['#f59e0b','#3b82f6','#8b5cf6','#10b981'], borderRadius: 8}]
        },
        options: {responsive: true, plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}}
    });

    // Scholarship comparison - bar chart
    var sStats = @json($scholarshipStats->map(fn($s) => ['name' => $s->name, 'total' => $s->applications_count, 'accepted' => $s->accepted_count]));
    new Chart(document.getElementById('scholarshipChart'), {
        type: 'bar',
        data: {
            labels: sStats.map(s => s.name.replace('Beasiswa Prestasi ','')),
            datasets: [
                {label: 'Total Pendaftar', data: sStats.map(s => s.total), backgroundColor: 'rgba(99,102,241,0.8)', borderRadius: 8},
                {label: 'Diterima', data: sStats.map(s => s.accepted), backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 8}
            ]
        },
        options: {responsive: true, plugins: {legend: {position: 'bottom'}}, scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}}
    });

    // Acceptance ratio - doughnut
    new Chart(document.getElementById('acceptanceChart'), {
        type: 'doughnut',
        data: {
            labels: ['Diterima','Ditolak','Belum Diverifikasi','Diproses'],
            datasets: [{data: [{{ $stats['accepted'] }}, {{ $stats['rejected'] }}, {{ $stats['pending'] }}, {{ $stats['processing'] }}], backgroundColor: ['#10b981','#ef4444','#f59e0b','#3b82f6'], borderWidth: 0, spacing: 4}]
        },
        options: {responsive: true, plugins: {legend: {position: 'bottom'}}, cutout: '65%'}
    });
});
</script>
@endpush
