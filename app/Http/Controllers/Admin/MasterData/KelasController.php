<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(): View
    {
        $dataKelas = Kelas::query()
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10);

        return view('admin.master-data.kelas.index', [
            'title' => 'Data Kelas',
            'subtitle' => 'Kelola data kelas untuk sistem absensi siswa.',
            'dataKelas' => $dataKelas,
        ]);
    }

    public function create(): View
    {
        return view('admin.master-data.kelas.create', [
            'title' => 'Tambah Kelas',
            'subtitle' => 'Tambahkan data kelas baru.',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:20', Rule::unique('kelas', 'kode_kelas')],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'tingkat' => ['required', 'string', 'max:20'],
            'kapasitas' => ['nullable', 'integer', 'min:0'],
            'is_aktif' => ['nullable'],
        ], [
            'kode_kelas.required' => 'Kode kelas wajib diisi.',
            'kode_kelas.unique' => 'Kode kelas sudah digunakan.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required' => 'Tingkat wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
        ]);

        Kelas::create([
            'kode_kelas' => $validated['kode_kelas'],
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat' => $validated['tingkat'],
            'kapasitas' => $validated['kapasitas'] ?? null,
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return redirect()
            ->route('admin.master-data.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show(string $kelas): View
    {
        $dataKelas = Kelas::findOrFail($kelas);

        return view('admin.master-data.kelas.show', [
            'title' => 'Detail Kelas',
            'subtitle' => 'Lihat detail data kelas.',
            'kelas' => $dataKelas,
        ]);
    }

    public function edit(string $kelas): View
    {
        $dataKelas = Kelas::findOrFail($kelas);

        return view('admin.master-data.kelas.edit', [
            'title' => 'Edit Kelas',
            'subtitle' => 'Ubah data kelas yang sudah ada.',
            'kelas' => $dataKelas,
        ]);
    }

    public function update(Request $request, string $kelas): RedirectResponse
    {
        $dataKelas = Kelas::findOrFail($kelas);

        $validated = $request->validate([
            'kode_kelas' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kelas', 'kode_kelas')->ignore($dataKelas->id, 'id'),
            ],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'tingkat' => ['required', 'string', 'max:20'],
            'kapasitas' => ['nullable', 'integer', 'min:0'],
            'is_aktif' => ['nullable'],
        ], [
            'kode_kelas.required' => 'Kode kelas wajib diisi.',
            'kode_kelas.unique' => 'Kode kelas sudah digunakan.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat.required' => 'Tingkat wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
        ]);

        $dataKelas->update([
            'kode_kelas' => $validated['kode_kelas'],
            'nama_kelas' => $validated['nama_kelas'],
            'tingkat' => $validated['tingkat'],
            'kapasitas' => $validated['kapasitas'] ?? null,
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return redirect()
            ->route('admin.master-data.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(string $kelas): RedirectResponse
    {
        $dataKelas = Kelas::findOrFail($kelas);
        $dataKelas->delete();

        return redirect()
            ->route('admin.master-data.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}