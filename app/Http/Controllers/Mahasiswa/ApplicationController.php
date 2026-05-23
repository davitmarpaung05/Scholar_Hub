<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationFile;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    // Konstanta IPK Mahasiswa
    const STUDENT_IPK = 3.40;

    public function create()
    {
        $user = Auth::user();
        $scholarships = Scholarship::active()->get();
        $ipk = self::STUDENT_IPK; // Ambil IPK

        // Cek pengajuan aktif
        $existingApp = Application::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->first();

        return view('mahasiswa.application-form', compact('user', 'scholarships', 'ipk', 'existingApp'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $ipk = self::STUDENT_IPK; // IPK dari konstanta

        if ($ipk < 3.0) {
            return back()->with('toast', ['type' => 'error', 'message' => 'IPK Anda tidak memenuhi syarat minimum (3.00).']);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|regex:/^[0-9]+$/|min:10|max:15',
            'semester' => 'required|integer|min:1|max:8',
            'scholarship_id' => 'required|exists:scholarships,id',
            'berkas' => 'required|file|mimes:pdf,jpg,jpeg,png,zip|max:5120',
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 8.',
            'scholarship_id.required' => 'Pilihan beasiswa wajib dipilih.',
            'berkas.required' => 'Berkas wajib diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF, JPG, PNG, atau ZIP.',
            'berkas.max' => 'Ukuran berkas maksimal 5MB.',
        ]);

        // Cek duplikasi pengajuan
        $duplicate = Application::where('user_id', $user->id)
            ->where('scholarship_id', $request->scholarship_id)
            ->whereIn('status', ['pending', 'processing'])
            ->first();

        if ($duplicate) {
            return back()->with('toast', ['type' => 'error', 'message' => 'Anda sudah memiliki pengajuan aktif untuk beasiswa ini.']);
        }

        $application = Application::create([
            'user_id' => $user->id,
            'scholarship_id' => $request->scholarship_id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'semester' => $request->semester,
            'ipk' => $ipk,
            'status' => 'pending',
        ]);

        // Proses upload berkas
        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $path = $file->store('applications/' . $application->id, 'public');

            ApplicationFile::create([
                'application_id' => $application->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()->route('mahasiswa.applications')
            ->with('toast', ['type' => 'success', 'message' => 'Pendaftaran beasiswa berhasil! Status: Belum Diverifikasi.']);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Application::where('user_id', $user->id)->with(['scholarship', 'files']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->paginate(10);

        return view('mahasiswa.applications', compact('applications'));
    }

    public function show($id)
    {
        $application = Application::where('user_id', Auth::id())
            ->with(['scholarship', 'files', 'reviewer'])
            ->findOrFail($id);

        return view('mahasiswa.application-detail', compact('application'));
    }
}
