<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SemesterController extends Controller
{
    public function index(): View
    {
        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.master-data.semester.index', compact('dataSemester'));
    }

    public function create(): View
    {
        $dataTahunAjaran = TahunAjaran::orderByDesc('id')->get();

        return view('admin.master-data.semester.create', compact('dataTahunAjaran'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_semester' => ['required', 'string', 'max:20'],
            'urutan_semester' => ['required', 'integer', 'min:1', 'max:9'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $request->validate([
            'urutan_semester' => [
                Rule::unique('semester', 'urutan_semester')
                    ->where(function ($query) use ($request) {
                        return $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
                    }),
            ],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        Semester::create($dataValid);

        return redirect()
            ->route('admin.master-data.semester.index')
            ->with('success', 'Data semester berhasil ditambahkan.');
    }

    public function show(Semester $semester): View
    {
        $semester->load('tahunAjaran');

        return view('admin.master-data.semester.show', compact('semester'));
    }

    public function edit(Semester $semester): View
    {
        $dataTahunAjaran = TahunAjaran::orderByDesc('id')->get();

        return view('admin.master-data.semester.edit', compact('semester', 'dataTahunAjaran'));
    }

    public function update(Request $request, Semester $semester): RedirectResponse
    {
        $dataValid = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'nama_semester' => ['required', 'string', 'max:20'],
            'urutan_semester' => ['required', 'integer', 'min:1', 'max:9'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $request->validate([
            'urutan_semester' => [
                Rule::unique('semester', 'urutan_semester')
                    ->where(function ($query) use ($request) {
                        return $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
                    })
                    ->ignore($semester->id),
            ],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        $semester->update($dataValid);

        return redirect()
            ->route('admin.master-data.semester.index')
            ->with('success', 'Data semester berhasil diubah.');
    }

    public function destroy(Semester $semester): RedirectResponse
    {
        $semester->delete();

        return redirect()
            ->route('admin.master-data.semester.index')
            ->with('success', 'Data semester berhasil dihapus.');
    }
}