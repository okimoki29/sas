<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function index(): View
    {
        $dataTahunAjaran = TahunAjaran::orderByDesc('id')->paginate(10);

        return view('admin.master-data.tahun-ajaran.index', compact('dataTahunAjaran'));
    }

    public function create(): View
    {
        return view('admin.master-data.tahun-ajaran.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'nama_tahun_ajaran' => ['required', 'string', 'max:20', 'unique:tahun_ajaran,nama_tahun_ajaran'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        TahunAjaran::create($dataValid);

        return redirect()
            ->route('admin.master-data.tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil ditambahkan.');
    }

    public function show(TahunAjaran $tahunAjaran): View
    {
        return view('admin.master-data.tahun-ajaran.show', compact('tahunAjaran'));
    }

    public function edit(TahunAjaran $tahunAjaran): View
    {
        return view('admin.master-data.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $dataValid = $request->validate([
            'nama_tahun_ajaran' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tahun_ajaran', 'nama_tahun_ajaran')->ignore($tahunAjaran->id),
            ],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        $tahunAjaran->update($dataValid);

        return redirect()
            ->route('admin.master-data.tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil diubah.');
    }

    public function destroy(TahunAjaran $tahunAjaran): RedirectResponse
    {
        $dipakaiSemester = Semester::where('tahun_ajaran_id', $tahunAjaran->id)->exists();

        if ($dipakaiSemester) {
            return redirect()
                ->route('admin.master-data.tahun-ajaran.index')
                ->with('error', 'Data tahun ajaran tidak bisa dihapus karena masih digunakan pada data semester.');
        }

        $tahunAjaran->delete();

        return redirect()
            ->route('admin.master-data.tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil dihapus.');
    }
}