<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    public function index(): View
    {
        $dataMataPelajaran = MataPelajaran::orderByDesc('id')->paginate(10);

        return view('admin.master-data.mata-pelajaran.index', compact('dataMataPelajaran'));
    }

    public function create(): View
    {
        return view('admin.master-data.mata-pelajaran.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'kode_mata_pelajaran' => ['required', 'string', 'max:30', 'unique:mata_pelajaran,kode_mata_pelajaran'],
            'nama_mata_pelajaran' => ['required', 'string', 'max:150', 'unique:mata_pelajaran,nama_mata_pelajaran'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        MataPelajaran::create($dataValid);

        return redirect()
            ->route('admin.master-data.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function show(MataPelajaran $mataPelajaran): View
    {
        return view('admin.master-data.mata-pelajaran.show', compact('mataPelajaran'));
    }

    public function edit(MataPelajaran $mataPelajaran): View
    {
        return view('admin.master-data.mata-pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $dataValid = $request->validate([
            'kode_mata_pelajaran' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mata_pelajaran', 'kode_mata_pelajaran')->ignore($mataPelajaran->id),
            ],
            'nama_mata_pelajaran' => [
                'required',
                'string',
                'max:150',
                Rule::unique('mata_pelajaran', 'nama_mata_pelajaran')->ignore($mataPelajaran->id),
            ],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        $mataPelajaran->update($dataValid);

        return redirect()
            ->route('admin.master-data.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil diubah.');
    }

    public function destroy(MataPelajaran $mataPelajaran): RedirectResponse
    {
        $mataPelajaran->delete();

        return redirect()
            ->route('admin.master-data.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}