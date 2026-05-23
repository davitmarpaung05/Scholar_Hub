<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $applications = Application::where('user_id', $user->id)
            ->with('scholarship')
            ->latest()
            ->get();

        $stats = [
            'total' => $applications->count(),
            'pending' => $applications->where('status', 'pending')->count(),
            'processing' => $applications->where('status', 'processing')->count(),
            'accepted' => $applications->where('status', 'accepted')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];

        // Ambil IPK
        $ipk = ApplicationController::STUDENT_IPK;

        return view('mahasiswa.dashboard', compact('user', 'applications', 'stats', 'ipk'));
    }
}
