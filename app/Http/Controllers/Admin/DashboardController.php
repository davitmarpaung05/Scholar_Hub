<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_applications' => Application::count(),
            'pending' => Application::where('status', 'pending')->count(),
            'processing' => Application::where('status', 'processing')->count(),
            'accepted' => Application::where('status', 'accepted')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
            'total_students' => User::where('role', 'mahasiswa')->count(),
            'total_scholarships' => Scholarship::count(),
        ];

        $recentApplications = Application::with(['user', 'scholarship'])
            ->latest()
            ->take(5)
            ->get();

        // Monthly application data for chart
        $monthlyData = Application::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        $chartLabels = [];
        $chartData = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $months[$i - 1];
            $chartData[] = $monthlyData[$i] ?? 0;
        }

        // Status distribution for doughnut
        $statusData = [
            $stats['pending'],
            $stats['processing'],
            $stats['accepted'],
            $stats['rejected'],
        ];

        // Scholarship distribution
        $scholarshipStats = Scholarship::withCount('applications')->get();

        return view('admin.dashboard', compact(
            'stats', 'recentApplications', 'chartLabels', 'chartData',
            'statusData', 'scholarshipStats'
        ));
    }
}
