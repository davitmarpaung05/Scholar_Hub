<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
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
        ];

        // Monthly trends
        $monthlyData = Application::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted"),
                DB::raw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = $months;
        $chartTotal = [];
        $chartAccepted = [];
        $chartRejected = [];

        $monthlyMap = $monthlyData->keyBy('month');
        for ($i = 1; $i <= 12; $i++) {
            $chartTotal[] = $monthlyMap->get($i)->total ?? 0;
            $chartAccepted[] = $monthlyMap->get($i)->accepted ?? 0;
            $chartRejected[] = $monthlyMap->get($i)->rejected ?? 0;
        }

        // Scholarship comparison
        $scholarshipStats = Scholarship::withCount([
            'applications',
            'applications as accepted_count' => function ($q) {
                $q->where('status', 'accepted');
            }
        ])->get();

        // IPK distribution
        $ipkRanges = [
            '2.00-2.49' => Application::whereBetween('ipk', [2.00, 2.49])->count(),
            '2.50-2.99' => Application::whereBetween('ipk', [2.50, 2.99])->count(),
            '3.00-3.49' => Application::whereBetween('ipk', [3.00, 3.49])->count(),
            '3.50-4.00' => Application::whereBetween('ipk', [3.50, 4.00])->count(),
        ];

        return view('admin.statistics', compact(
            'stats', 'chartLabels', 'chartTotal', 'chartAccepted', 'chartRejected',
            'scholarshipStats', 'ipkRanges'
        ));
    }
}
