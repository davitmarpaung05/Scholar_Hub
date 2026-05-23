@extends('layouts.admin')
@section('title', 'Admin Dashboard - ScholarHub')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Admin / Dashboard')
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php $cards = [['l'=>'Total Pengajuan','v'=>$stats['total_applications'],'c'=>'from-indigo-500 to-blue-500','i'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],['l'=>'Belum Diverifikasi','v'=>$stats['pending'],'c'=>'from-amber-500 to-yellow-500','i'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],['l'=>'Diterima','v'=>$stats['accepted'],'c'=>'from-emerald-500 to-green-500','i'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],['l'=>'Ditolak','v'=>$stats['rejected'],'c'=>'from-red-500 to-rose-500','i'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z']] @endphp
    @foreach($cards as $i => $c)
    <div class="stat-card animate-fade-in-up" style="animation-delay:{{ $i*0.1 }}s">
        <div class="flex items-center justify-between mb-3"><div class="w-10 h-10 bg-gradient-to-br {{ $c['c'] }} rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['i'] }}"/></svg></div></div>
        <p class="text-2xl font-black text-gray-800">{{ $c['v'] }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $c['l'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Tren Pendaftaran {{ now()->year }}</h3>
        <canvas id="trendChart" height="200"></canvas>
    </div>
    <div class="card-hover p-6">
        <h3 class="font-bold text-gray-900 mb-4">Distribusi Status</h3>
        <canvas id="statusChart" height="200"></canvas>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
    @foreach($scholarshipStats as $ss)
    <div class="stat-card">
        <h4 class="font-bold text-gray-900 mb-2">{{ $ss->name }}</h4>
        <div class="flex items-end justify-between">
            <div><p class="text-3xl font-black gradient-text">{{ $ss->applications_count }}</p><p class="text-xs text-gray-500">Total Pendaftar</p></div>
            <div class="text-right"><p class="text-lg font-bold text-emerald-600">{{ $ss->acceptedCount() }}</p><p class="text-xs text-gray-500">Diterima</p></div>
        </div>
        <div class="mt-3 bg-gray-200 rounded-full h-2"><div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full" style="width:{{ $ss->quota > 0 ? min(100, ($ss->acceptedCount()/$ss->quota)*100) : 0 }}%"></div></div>
        <p class="text-xs text-gray-500 mt-1">{{ $ss->acceptedCount() }}/{{ $ss->quota }} kuota terisi</p>
    </div>
    @endforeach
</div>

<div class="card-hover p-6">
    <div class="flex items-center justify-between mb-4"><h3 class="font-bold text-gray-900">Pengajuan Terbaru</h3><a href="{{ route('admin.applications.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat Semua →</a></div>
    @if($recentApplications->isEmpty())
    <div class="empty-state py-8"><p class="text-gray-400">Belum ada pengajuan.</p></div>
    @else
    <div class="overflow-x-auto">
        <table class="table-modern">
            <thead><tr><th>Nama</th><th>Beasiswa</th><th>IPK</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($recentApplications as $app)
                <tr>
                    <td><div><p class="font-semibold">{{ $app->full_name }}</p><p class="text-xs text-gray-500">{{ $app->user->nim ?? '-' }}</p></div></td>
                    <td>{{ $app->scholarship->name }}</td>
                    <td><span class="font-semibold">{{ number_format($app->ipk, 2) }}</span></td>
                    <td><span class="badge badge-{{ $app->status_color }}">{{ $app->status_label }}</span></td>
                    <td class="text-sm">{{ $app->created_at->format('d M Y') }}</td>
                    <td><a href="{{ route('admin.applications.show', $app->id) }}" class="text-indigo-600 hover:underline text-sm">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('trendChart'), {
        type: 'bar', data: {
            labels: @json($chartLabels),
            datasets: [{label: 'Pendaftar', data: @json($chartData), backgroundColor: 'rgba(99,102,241,0.8)', borderRadius: 8}]
        }, options: {responsive: true, plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true, ticks: {stepSize: 1}}}}
    });
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut', data: {
            labels: ['Belum Diverifikasi','Diproses','Diterima','Ditolak'],
            datasets: [{data: @json($statusData), backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444'], borderWidth: 0, spacing: 4}]
        }, options: {responsive: true, plugins: {legend: {position: 'bottom'}}, cutout: '65%'}
    });
});
</script>
@endpush
