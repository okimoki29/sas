<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = 10;

        $kelasX = Kelas::where('tingkat', '10')->first();
        $kelasXI = Kelas::where('tingkat', '11')->first();
        $kelasXII = Kelas::where('tingkat', '12')->first();

        $dataSiswaPerKelas = [];

        if ($kelasX) {
            $collectionX = Siswa::with('kelas')
                ->where('kelas_id', $kelasX->id)
                ->where('is_aktif', true)
                ->orderBy('nama_siswa')
                ->get();

            $dataSiswaPerKelas['Kelas X'] = $this->paginateCollection(
                $collectionX,
                $perPage,
                $request->query('page_x', 1),
                'page_x'
            );
        }

        if ($kelasXI) {
            $collectionXI = Siswa::with('kelas')
                ->where('kelas_id', $kelasXI->id)
                ->where('is_aktif', true)
                ->orderBy('nama_siswa')
                ->get();

            $dataSiswaPerKelas['Kelas XI'] = $this->paginateCollection(
                $collectionXI,
                $perPage,
                $request->query('page_xi', 1),
                'page_xi'
            );
        }

        if ($kelasXII) {
            $collectionXII = Siswa::with('kelas')
                ->where('kelas_id', $kelasXII->id)
                ->where('is_aktif', true)
                ->orderBy('nama_siswa')
                ->get();

            $dataSiswaPerKelas['Kelas XII'] = $this->paginateCollection(
                $collectionXII,
                $perPage,
                $request->query('page_xii', 1),
                'page_xii'
            );
        }

        return view('admin.master-data.siswa.index', compact('dataSiswaPerKelas'));
    }

    public function create(): View
    {
        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.master-data.siswa.create', compact('dataKelas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'nis' => ['required', 'string', 'max:30', 'unique:siswa,nis'],
            'nisn' => ['nullable', 'string', 'max:30', 'unique:siswa,nisn'],
            'nama_siswa' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'no_hp_wali' => ['nullable', 'string', 'max:20'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        Siswa::create($dataValid);

        return redirect()
            ->route('admin.master-data.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load('kelas');

        return view('admin.master-data.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa): View
    {
        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.master-data.siswa.edit', compact('siswa', 'dataKelas'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
            ],
            'nisn' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('siswa', 'nisn')->ignore($siswa->id),
            ],
            'nama_siswa' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'no_hp_wali' => ['nullable', 'string', 'max:20'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        $siswa->update($dataValid);

        return redirect()
            ->route('admin.master-data.siswa.index')
            ->with('success', 'Data siswa berhasil diubah.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()
            ->route('admin.master-data.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function generateAkses(Siswa $siswa): RedirectResponse
    {
        $siswa->update([
            'kode_akses' => $siswa->kode_akses ?: 'SISWA-' . $siswa->nis,
            'token_akses' => $this->buatTokenAkses(),
        ]);

        return redirect()
            ->route('admin.master-data.siswa.index')
            ->with('success', 'Kode akses dan token wali murid berhasil digenerate.');
    }

    public function resetToken(Siswa $siswa): RedirectResponse
    {
        if (empty($siswa->kode_akses)) {
            $siswa->kode_akses = 'SISWA-' . $siswa->nis;
        }

        $siswa->token_akses = $this->buatTokenAkses();
        $siswa->save();

        return redirect()
            ->route('admin.master-data.siswa.index')
            ->with('success', 'Token wali murid berhasil direset.');
    }

    private function buatTokenAkses(): string
    {
        return 'TK-' . strtoupper(Str::random(10));
    }

    private function paginateCollection(Collection $items, int $perPage, int $currentPage, string $pageName): LengthAwarePaginator
    {
        $currentPage = max(1, $currentPage);

        $currentItems = $items
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        return new LengthAwarePaginator(
            $currentItems,
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => $pageName,
                'query' => request()->query(),
            ]
        );
    }
}