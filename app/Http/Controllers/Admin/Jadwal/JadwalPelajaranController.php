<?php

namespace App\Http\Controllers\Admin\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Hari;
use App\Models\JadwalPelajaran;
use App\Models\JamPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalPelajaranController extends Controller
{
    public function index(Request $request): View
    {
        $kelasId = $request->query('kelas_id');
        $hariId = $request->query('hari_id');

        $dataKelas = Kelas::orderBy('nama_kelas')->get();
        $dataHari = Hari::orderBy('urutan_hari')->get();

        $dataJadwal = JadwalPelajaran::with([
            'kelas',
            'hari',
            'jamPelajaran',
            'guru',
            'mataPelajaran',
        ])
            ->when(!empty($kelasId), function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when(!empty($hariId), function ($query) use ($hariId) {
                $query->where('hari_id', $hariId);
            })
            ->orderBy('kelas_id')
            ->orderBy('hari_id')
            ->orderBy('jam_pelajaran_id')
            ->get();

        $dataJadwalPerKelas = $dataJadwal->groupBy(function ($item) {
            return $item->kelas?->nama_kelas ?? 'Tanpa Kelas';
        });

        $jadwalAkademik = collect();

        if (!empty($kelasId) && !empty($hariId)) {
            $jadwalAkademik = JadwalPelajaran::with([
                'guru',
                'mataPelajaran',
                'jamPelajaran',
            ])
                ->where('kelas_id', $kelasId)
                ->where('hari_id', $hariId)
                ->where('jenis_jadwal', 'pelajaran')
                ->orderBy('jam_pelajaran_id')
                ->get();
        }

        $guruPertamaAkademik = $jadwalAkademik->first()?->guru;
        $guruTerakhirAkademik = $jadwalAkademik->last()?->guru;

        return view('admin.jadwal.jadwal-pelajaran.index', [
            'title' => 'Jadwal Pelajaran',
            'subtitle' => 'Kelola jadwal pelajaran per kelas.',
            'dataKelas' => $dataKelas,
            'dataHari' => $dataHari,
            'kelasId' => $kelasId,
            'hariId' => $hariId,
            'dataJadwalPerKelas' => $dataJadwalPerKelas,
            'guruPertamaAkademik' => $guruPertamaAkademik,
            'guruTerakhirAkademik' => $guruTerakhirAkademik,
        ]);
    }

    public function create(): View
    {
        $dataKelas = Kelas::orderBy('nama_kelas')->get();
        $dataHari = Hari::orderBy('urutan_hari')->get();
        $dataJamPelajaran = JamPelajaran::orderBy('nomor_jam')->get();
        $dataGuru = Guru::orderBy('nama_guru')->get();
        $dataMataPelajaran = MataPelajaran::orderBy('nama_mata_pelajaran')->get();

        return view('admin.jadwal.jadwal-pelajaran.create', compact(
            'dataKelas',
            'dataHari',
            'dataJamPelajaran',
            'dataGuru',
            'dataMataPelajaran'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'hari_id' => ['required', 'exists:hari,id'],
            'jam_pelajaran_id' => [
                'required',
                'exists:jam_pelajaran,id',
                Rule::unique('jadwal_pelajaran', 'jam_pelajaran_id')->where(function ($query) use ($request) {
                    return $query->where('kelas_id', $request->kelas_id)
                        ->where('hari_id', $request->hari_id);
                }),
            ],
            'jenis_jadwal' => ['required', 'in:pelajaran,non_pelajaran'],
            'guru_id' => ['nullable', 'exists:guru,id'],
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'is_aktif' => ['nullable', 'boolean'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'hari_id.required' => 'Hari wajib dipilih.',
            'jam_pelajaran_id.required' => 'Jam pelajaran wajib dipilih.',
            'jam_pelajaran_id.unique' => 'Slot jam pada kelas dan hari tersebut sudah terisi.',
            'jenis_jadwal.required' => 'Jenis jadwal wajib dipilih.',
            'jenis_jadwal.in' => 'Jenis jadwal harus pelajaran atau non_pelajaran.',
        ]);

        if ($dataValid['jenis_jadwal'] === 'pelajaran') {
            if (empty($dataValid['guru_id']) || empty($dataValid['mata_pelajaran_id'])) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'guru_id' => 'Guru wajib dipilih untuk jenis jadwal pelajaran.',
                        'mata_pelajaran_id' => 'Mata pelajaran wajib dipilih untuk jenis jadwal pelajaran.',
                    ]);
            }
        }

        if ($dataValid['jenis_jadwal'] === 'non_pelajaran') {
            $dataValid['guru_id'] = null;
            $dataValid['mata_pelajaran_id'] = null;
        }

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        JadwalPelajaran::create($dataValid);

        return redirect()
            ->route('admin.jadwal.jadwal-pelajaran.index')
            ->with('success', 'Data jadwal pelajaran berhasil ditambahkan.');
    }

    public function show(JadwalPelajaran $jadwalPelajaran): View
    {
        $jadwalPelajaran->load([
            'kelas',
            'hari',
            'jamPelajaran',
            'guru',
            'mataPelajaran',
        ]);

        return view('admin.jadwal.jadwal-pelajaran.show', [
            'title' => 'Detail Jadwal Pelajaran',
            'subtitle' => 'Informasi lengkap slot jadwal pelajaran.',
            'jadwalPelajaran' => $jadwalPelajaran,
        ]);
    }

    public function edit(JadwalPelajaran $jadwalPelajaran): View
    {
        $dataKelas = Kelas::orderBy('nama_kelas')->get();
        $dataHari = Hari::orderBy('urutan_hari')->get();
        $dataJamPelajaran = JamPelajaran::orderBy('nomor_jam')->get();
        $dataGuru = Guru::orderBy('nama_guru')->get();
        $dataMataPelajaran = MataPelajaran::orderBy('nama_mata_pelajaran')->get();

        return view('admin.jadwal.jadwal-pelajaran.edit', compact(
            'jadwalPelajaran',
            'dataKelas',
            'dataHari',
            'dataJamPelajaran',
            'dataGuru',
            'dataMataPelajaran'
        ));
    }

    public function update(Request $request, JadwalPelajaran $jadwalPelajaran): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'hari_id' => ['required', 'exists:hari,id'],
            'jam_pelajaran_id' => [
                'required',
                'exists:jam_pelajaran,id',
                Rule::unique('jadwal_pelajaran', 'jam_pelajaran_id')->where(function ($query) use ($request) {
                    return $query->where('kelas_id', $request->kelas_id)
                        ->where('hari_id', $request->hari_id);
                })->ignore($jadwalPelajaran->id),
            ],
            'jenis_jadwal' => ['required', 'in:pelajaran,non_pelajaran'],
            'guru_id' => ['nullable', 'exists:guru,id'],
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajaran,id'],
            'is_aktif' => ['nullable', 'boolean'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'hari_id.required' => 'Hari wajib dipilih.',
            'jam_pelajaran_id.required' => 'Jam pelajaran wajib dipilih.',
            'jam_pelajaran_id.unique' => 'Slot jam pada kelas dan hari tersebut sudah terisi.',
            'jenis_jadwal.required' => 'Jenis jadwal wajib dipilih.',
            'jenis_jadwal.in' => 'Jenis jadwal harus pelajaran atau non_pelajaran.',
        ]);

        if ($dataValid['jenis_jadwal'] === 'pelajaran') {
            if (empty($dataValid['guru_id']) || empty($dataValid['mata_pelajaran_id'])) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'guru_id' => 'Guru wajib dipilih untuk jenis jadwal pelajaran.',
                        'mata_pelajaran_id' => 'Mata pelajaran wajib dipilih untuk jenis jadwal pelajaran.',
                    ]);
            }
        }

        if ($dataValid['jenis_jadwal'] === 'non_pelajaran') {
            $dataValid['guru_id'] = null;
            $dataValid['mata_pelajaran_id'] = null;
        }

        $dataValid['is_aktif'] = $request->boolean('is_aktif');

        $jadwalPelajaran->update($dataValid);

        return redirect()
            ->route('admin.jadwal.jadwal-pelajaran.index')
            ->with('success', 'Data jadwal pelajaran berhasil diubah.');
    }

    public function destroy(JadwalPelajaran $jadwalPelajaran): RedirectResponse
    {
        $jadwalPelajaran->delete();

        return redirect()
            ->route('admin.jadwal.jadwal-pelajaran.index')
            ->with('success', 'Data jadwal pelajaran berhasil dihapus.');
    }
}