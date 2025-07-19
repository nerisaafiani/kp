<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Imports\ProjectsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProjectController extends Controller
{
    // Tampilkan daftar proyek
    public function index(Request $request)
    {
        if ($request->has('page')) {
            session(['projects_page' => $request->get('page')]);
        }

        $query = Project::query();

        // 🔍 Search global (semua kolom penting)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_proyek', 'like', "%{$search}%")
                ->orWhere('witel', 'like', "%{$search}%")
                ->orWhere('subdistrict', 'like', "%{$search}%")
                ->orWhere('waspang', 'like', "%{$search}%")
                ->orWhere('tim_ut', 'like', "%{$search}%");
            });
        }

        // Filter berjenjang
        if ($request->filled('witel')) {
            $query->where('witel', $request->witel);
        }
        if ($request->filled('subdistrict')) {
            $query->where('subdistrict', $request->subdistrict);
        }
        if ($request->filled('waspang')) {
            $query->where('waspang', $request->waspang);
        }
        if ($request->filled('tim_ut')) {
            $query->where('tim_ut', $request->tim_ut);
        }

        $projects = $query->paginate(20);

        // Ambil daftar unik (untuk dropdown)
        $witels = Project::select('witel')->distinct()->orderBy('witel')->pluck('witel');
        $subdistricts = Project::select('subdistrict')->distinct()->orderBy('subdistrict')->pluck('subdistrict');
        $waspangs = Project::select('waspang')->distinct()->orderBy('waspang')->pluck('waspang');
        $timuts = Project::select('tim_ut')->distinct()->orderBy('tim_ut')->pluck('tim_ut');

        return view('projects.index', compact('projects', 'witels', 'subdistricts', 'waspangs', 'timuts'));
    }

    public function filterOptions(Request $request)
    {
        $query = Project::query();

        if ($request->filled('witel')) {
            $query->where('witel', $request->witel);
        }
        if ($request->filled('subdistrict')) {
            $query->where('subdistrict', $request->subdistrict);
        }
        if ($request->filled('waspang')) {
            $query->where('waspang', $request->waspang);
        }

        $options = [
            'subdistricts' => $query->select('subdistrict')->distinct()->pluck('subdistrict'),
            'waspangs' => $query->select('waspang')->distinct()->pluck('waspang'),
            'timuts' => $query->select('tim_ut')->distinct()->pluck('tim_ut'),
        ];

        return response()->json($options);
    }


    // Import Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new ProjectsImport, $request->file('file'));

        return back()->with('success', 'Data proyek berhasil diimport!');
    }

    // CRUD dasar
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // public function update(Request $request, Project $project)
    // {
    //     $project->update($request->all());
    //     return redirect()->route('projects.index')->with('success', 'Data diperbarui!');
    // }

     public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'witel' => 'nullable|string|max:255',
            'subdistrict' => 'nullable|string|max:255',
            'waspang' => 'nullable|string|max:255',
            'tim_ut' => 'nullable|string|max:255',
        ]);

        $conflictMessages = $this->checkWaspangUtConflict(
            $validated['subdistrict'] ?? null,
            $validated['waspang'] ?? null,
            $validated['tim_ut'] ?? null,
            $project->id
        );

        if (!empty($conflictMessages)) {
            return back()
                ->withErrors($conflictMessages)
                ->withInput();
        }

        $project->update($validated);

        return redirect()
            ->route('projects.index', ['page' => session('projects_page', 1)])
            ->with('success', 'Data proyek berhasil diperbarui.');
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back()->with('success', 'Data dihapus!');
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'witel' => 'nullable|string|max:255',
            'subdistrict' => 'nullable|string|max:255',
            'waspang' => 'nullable|string|max:255',
            'tim_ut' => 'nullable|string|max:255',
            // tambahkan validasi lain sesuai kebutuhan
        ]);

        $conflictMessages = $this->checkWaspangUtConflict(
            $validated['subdistrict'] ?? null,
            $validated['waspang'] ?? null,
            $validated['tim_ut'] ?? null
        );

        if (!empty($conflictMessages)) {
            return back()
                ->withErrors($conflictMessages)
                ->withInput();
        }

        Project::create($validated);

        return redirect()
            ->route('projects.index', ['page' => session('projects_page', 1)])
            ->with('success', 'Data proyek berhasil ditambahkan.');
    }

    private function checkWaspangUtConflict($subdistrict, $waspang, $timUt, $ignoreId = null)
    {
        $messages = [];

        if (!$subdistrict) {
            return $messages;
        }

        // Jika Waspang sudah pernah menjadi Tim UT di subdistrict yang sama
        if ($waspang) {
            $existsAsTimUt = Project::where('subdistrict', $subdistrict)
                ->where('tim_ut', $waspang)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($existsAsTimUt) {
                $messages[] = "{$waspang} sudah ditugaskan sebagai Tim UT di subdistrict {$subdistrict}. Tidak boleh ditetapkan sebagai Waspang di tempat yang sama.";
            }
        }

        // Jika Tim UT sudah pernah menjadi Waspang di subdistrict yang sama
        if ($timUt) {
            $existsAsWaspang = Project::where('subdistrict', $subdistrict)
                ->where('waspang', $timUt)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($existsAsWaspang) {
                $messages[] = "{$timUt} sudah ditugaskan sebagai Waspang di subdistrict {$subdistrict}. Tidak boleh ditetapkan sebagai Tim UT di tempat yang sama.";
            }
        }

        return $messages;
    }

}
