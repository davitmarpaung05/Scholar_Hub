<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Scholarship;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::active()->get();
        $stats = [
            'total_applicants' => Application::count(),
            'total_accepted' => Application::where('status', 'accepted')->count(),
            'total_scholarships' => Scholarship::count(),
            'total_students' => User::where('role', 'mahasiswa')->count(),
        ];

        return view('home', compact('scholarships', 'stats'));
    }

    public function about()
    {
        return view('about');
    }

    public function scholarships()
    {
        $scholarships = Scholarship::active()->withCount('applications')->get();
        return view('scholarships', compact('scholarships'));
    }

    public function scholarshipDetail($slug)
    {
        $scholarship = Scholarship::where('slug', $slug)->firstOrFail();
        return view('scholarship-detail', compact('scholarship'));
    }
}
