<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['user', 'scholarship']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('nim', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by scholarship
        if ($request->filled('scholarship_id')) {
            $query->where('scholarship_id', $request->scholarship_id);
        }

        $applications = $query->latest()->paginate(10)->appends($request->query());

        $scholarships = \App\Models\Scholarship::all();

        return view('admin.applications.index', compact('applications', 'scholarships'));
    }

    public function show($id)
    {
        $application = Application::with(['user', 'scholarship', 'files', 'reviewer'])->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,accepted,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $application = Application::findOrFail($id);
        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $statusLabel = Application::STATUS_LABELS[$request->status];

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Status pengajuan berhasil diubah menjadi: {$statusLabel}"
        ]);
    }

    public function approve($id)
    {
        $application = Application::findOrFail($id);
        $application->update([
            'status' => 'accepted',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => 'Pengajuan disetujui.',
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => 'Pengajuan berhasil disetujui!']);
    }

    public function reject(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $application->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => $request->admin_notes ?? 'Pengajuan ditolak.',
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => 'Pengajuan berhasil ditolak.']);
    }

    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('toast', ['type' => 'success', 'message' => 'Data pengajuan berhasil dihapus.']);
    }
}
