<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::withCount('applications')->latest()->paginate(10);
        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create()
    {
        return view('admin.scholarships.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:akademik,non_akademik',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'required|string',
            'quota' => 'required|integer|min:1',
            'min_ipk' => 'required|numeric|min:0|max:4',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'is_active' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['icon'] = $data['type'] === 'akademik' ? 'academic' : 'trophy';

        Scholarship::create($data);

        return redirect()->route('admin.scholarships.index')
            ->with('toast', ['type' => 'success', 'message' => 'Beasiswa berhasil ditambahkan!']);
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return view('admin.scholarships.form', compact('scholarship'));
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:akademik,non_akademik',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'required|string',
            'quota' => 'required|integer|min:1',
            'min_ipk' => 'required|numeric|min:0|max:4',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'is_active' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        $scholarship->update($data);

        return redirect()->route('admin.scholarships.index')
            ->with('toast', ['type' => 'success', 'message' => 'Beasiswa berhasil diperbarui!']);
    }

    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();
        return redirect()->route('admin.scholarships.index')
            ->with('toast', ['type' => 'success', 'message' => 'Beasiswa berhasil dihapus.']);
    }
}
