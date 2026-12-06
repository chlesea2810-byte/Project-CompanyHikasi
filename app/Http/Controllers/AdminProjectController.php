<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\School;
use Illuminate\Support\Facades\Storage;

class AdminProjectController extends Controller
{
    // READ: halaman utama project 
    public function index()
    {
        $projects = School::all();
        return view('admin.projects.index', compact('projects'));
    }

    // CREATE: form tambah
    public function create()
    {
        return view('admin.projects.create');
    }

    //simpan data baru
    // simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'coach_name'     => 'required|string|max:255',
            'member_count'   => 'required|integer',
            'achievements'    => 'nullable|string',
            'status'         => 'required|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects', 'public')
            : '';

        School::create([
            'name'         => $validated['name'],
            'address'      => $validated['address'],
            'coach_name'   => $validated['coach_name'],
            'member_count' => $validated['member_count'],
            'achievements' => $validated['achievements'] ?? '',
            'status'       => $validated['status'],
            'image_url'    => $imagePath,
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    // EDIT: Menampilkan form edit
    // EDIT: Menampilkan form edit
    public function edit($id)
    {
        $project = School::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    // UPDATE: Proses perbarui data
    public function update(Request $request, $id)
    {
        $project = School::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'coach_name'   => 'required|string|max:255',
            'member_count' => 'required|integer',
            'achievements' => 'nullable|string',
            'status'       => 'required|in:active,inactive',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $project->image_url;

        if ($request->hasFile('image')) {
            if ($project->image_url && Storage::disk('public')->exists($project->image_url)) {
                Storage::disk('public')->delete($project->image_url);
            }
            $imagePath = $request->file('image')->store('projects', 'public');
        }

        $project->update([
            'name'         => $validated['name'],
            'address'      => $validated['address'],
            'coach_name'   => $validated['coach_name'],
            'member_count' => $validated['member_count'],
            'achievements' => $validated['achievements'] ?? '',
            'status'       => $validated['status'],
            'image_url'    => $imagePath,
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    // DELETE: Proses hapus data
    public function destroy($id)
    {
        $project = School::findOrFail($id);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Data berhasil dihapus!');
    }

    public function exportPdf()
    {
        $projects = School::all();

        $pdf = PDF::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('projects.pdf');
    }

    
    
}