<?php

namespace App\Http\Controllers\Guru\Absensi;

use App\Http\Controllers\Controller;
use App\Models\AbsensiHarian;
use App\Models\DetailAbsensiSiswa;
use App\Models\Guru;
use App\Models\Hari;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Semester;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AbsensiMasukController extends Controller
{
    public function index(Request $request): View
    {
        $dataGuru = Guru::where('is_aktif', true)
            ->orderBy('nama_guru')
            ->get();

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $semesterAktif = Semester::where('is_aktif', true)->first();

        $guruId = $request->query('guru_id');
        $kelasId = $request->query('kelas_id');
        $tanggalAbsensi = $request->query('tanggal_absensi');

        $dataSiswa = collect();
        $guruPertamaAkademik = null;
        $pesanValidasiJadwal = null;
        $absensiSudahAda = null;

        $tanggalHariIni = Carbon::today()->toDateString();
        $labelHariIni = Carbon::today()->translatedFormat('l, d F Y');

        $dataPengingatHariIni = $this->ambilPengingatAbsensiMasukHarian($tanggalHariIni);

        $tugasGuruDipilihHariIni = collect();
        if (!empty($guruId)) {
            $tugasGuruDipilihHariIni = $dataPengingatHariIni
                ->where('guru_id', (int) $guruId)
                ->values();
        }

        if (!empty($kelasId) && !empty($tanggalAbsensi)) {
            $guruPertamaAkademik = $this->ambilGuruPertamaAkademik((int) $kelasId, $tanggalAbsensi);

            if (!$guruPertamaAkademik) {
                $pesanValidasiJadwal = 'Tidak ditemukan jadwal pelajaran akademik untuk kelas dan tanggal tersebut.';
            } else {
                $dataSiswa = Siswa::where('kelas_id', $kelasId)
                    ->where('is_aktif', true)
                    ->orderBy('nama_siswa')
                    ->get();

                $absensiSudahAda = AbsensiHarian::with(['kelas', 'guruMasuk'])
                    ->where('kelas_id', $kelasId)
                    ->whereDate('tanggal_absensi', $tanggalAbsensi)
                    ->first();
            }
        }

        return view('guru.absensi.absensi-masuk.index', compact(
            'dataGuru',
            'dataKelas',
            'semesterAktif',
            'guruId',
            'kelasId',
            'tanggalAbsensi',
            'dataSiswa',
            'guruPertamaAkademik',
            'pesanValidasiJadwal',
            'absensiSudahAda',
            'tanggalHariIni',
            'labelHariIni',
            'dataPengingatHariIni',
            'tugasGuruDipilihHariIni'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'guru_id' => ['required', 'exists:guru,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tanggal_absensi' => ['required', 'date'],
            'foto_kelas' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'catatan' => ['nullable', 'string'],
            'status_kehadiran' => ['required', 'array', 'min:1'],
            'status_kehadiran.*' => ['required', 'in:hadir,sakit,izin,alpha'],
            'catatan_siswa' => ['nullable', 'array'],
        ]);

        $semesterAktif = Semester::where('is_aktif', true)->first();

        if (!$semesterAktif) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_absensi' => 'Belum ada semester aktif. Atur periode aktif terlebih dahulu.',
                ]);
        }

        if (
            $dataValid['tanggal_absensi'] < $semesterAktif->tanggal_mulai ||
            $dataValid['tanggal_absensi'] > $semesterAktif->tanggal_selesai
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_absensi' => 'Tanggal absensi berada di luar rentang semester aktif.',
                ]);
        }

        $guruPertamaAkademik = $this->ambilGuruPertamaAkademik(
            (int) $dataValid['kelas_id'],
            $dataValid['tanggal_absensi']
        );

        if (!$guruPertamaAkademik) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'kelas_id' => 'Tidak ditemukan jadwal pelajaran akademik untuk kelas dan tanggal tersebut.',
                ]);
        }

        if ((int) $guruPertamaAkademik->id !== (int) $dataValid['guru_id']) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'guru_id' => 'Guru yang dipilih bukan guru pertama akademik pada hari tersebut.',
                ]);
        }

        $absensiSudahAda = AbsensiHarian::where('kelas_id', $dataValid['kelas_id'])
            ->whereDate('tanggal_absensi', $dataValid['tanggal_absensi'])
            ->exists();

        if ($absensiSudahAda) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_absensi' => 'Absensi masuk untuk kelas ini pada tanggal tersebut sudah dibuat.',
                ]);
        }

        $dataSiswaKelas = Siswa::where('kelas_id', $dataValid['kelas_id'])
            ->where('is_aktif', true)
            ->orderBy('nama_siswa')
            ->get();

        if ($dataSiswaKelas->isEmpty()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'kelas_id' => 'Tidak ada siswa aktif pada kelas yang dipilih.',
                ]);
        }

        $idSiswaAktif = $dataSiswaKelas
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->values()
            ->toArray();

        $idSiswaForm = collect(array_keys($dataValid['status_kehadiran']))
            ->map(fn ($id) => (string) $id)
            ->values()
            ->toArray();

        sort($idSiswaAktif);
        sort($idSiswaForm);

        if ($idSiswaAktif != $idSiswaForm) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'status_kehadiran' => 'Data status kehadiran siswa tidak lengkap atau tidak sesuai dengan kelas terpilih.',
                ]);
        }

        $pathFotoKelas = $request->file('foto_kelas')->store('foto-kelas', 'public');

        $absensiHarian = DB::transaction(function () use ($dataValid, $semesterAktif, $pathFotoKelas, $dataSiswaKelas, $request) {
            $absensiHarian = AbsensiHarian::create([
                'kelas_id' => $dataValid['kelas_id'],
                'semester_id' => $semesterAktif->id,
                'guru_masuk_id' => $dataValid['guru_id'],
                'tanggal_absensi' => $dataValid['tanggal_absensi'],
                'waktu_masuk' => now()->format('H:i:s'),
                'foto_kelas' => $pathFotoKelas,
                'catatan' => $dataValid['catatan'] ?? null,
            ]);

            foreach ($dataSiswaKelas as $siswa) {
                DetailAbsensiSiswa::create([
                    'absensi_harian_id' => $absensiHarian->id,
                    'siswa_id' => $siswa->id,
                    'status_kehadiran' => $dataValid['status_kehadiran'][(string) $siswa->id] ?? $dataValid['status_kehadiran'][$siswa->id],
                    'catatan' => $request->input("catatan_siswa.{$siswa->id}"),
                ]);
            }

            return $absensiHarian;
        });

        return redirect()
            ->route('guru.absensi.absensi-masuk.show', $absensiHarian)
            ->with('success', 'Absensi masuk berhasil disimpan.');
    }

    public function show(AbsensiHarian $absensiHarian): View
    {
        $absensiHarian->load([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'detailAbsensiSiswa.siswa',
        ]);

        return view('guru.absensi.absensi-masuk.show', compact('absensiHarian'));
    }

    private function ambilGuruPertamaAkademik(int $kelasId, string $tanggalAbsensi): ?Guru
    {
        $hari = $this->ambilHariDariTanggal($tanggalAbsensi);

        if (!$hari) {
            return null;
        }

        $jadwalPertama = JadwalPelajaran::query()
            ->select('jadwal_pelajaran.*')
            ->with(['guru', 'jamPelajaran'])
            ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
            ->where('jadwal_pelajaran.kelas_id', $kelasId)
            ->where('jadwal_pelajaran.hari_id', $hari->id)
            ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
            ->where('jadwal_pelajaran.is_aktif', true)
            ->orderBy('jam_pelajaran.nomor_jam')
            ->first();

        return $jadwalPertama?->guru;
    }

    private function ambilPengingatAbsensiMasukHarian(string $tanggalAbsensi): Collection
    {
        $hari = $this->ambilHariDariTanggal($tanggalAbsensi);

        if (!$hari) {
            return collect();
        }

        $semuaKelas = Kelas::where('is_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return $semuaKelas->map(function ($kelas) use ($hari, $tanggalAbsensi) {
            $jadwalPertama = JadwalPelajaran::query()
                ->select('jadwal_pelajaran.*')
                ->with(['guru', 'jamPelajaran'])
                ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
                ->where('jadwal_pelajaran.kelas_id', $kelas->id)
                ->where('jadwal_pelajaran.hari_id', $hari->id)
                ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
                ->where('jadwal_pelajaran.is_aktif', true)
                ->orderBy('jam_pelajaran.nomor_jam')
                ->first();

            if (!$jadwalPertama || !$jadwalPertama->guru) {
                return null;
            }

            $absensiSudahAda = AbsensiHarian::where('kelas_id', $kelas->id)
                ->whereDate('tanggal_absensi', $tanggalAbsensi)
                ->exists();

            return (object) [
                'kelas_id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'tingkat' => $kelas->tingkat,
                'guru_id' => $jadwalPertama->guru->id,
                'nama_guru' => $jadwalPertama->guru->nama_guru,
                'nomor_jam' => $jadwalPertama->jamPelajaran?->nomor_jam,
                'jam_mulai' => $jadwalPertama->jamPelajaran?->jam_mulai,
                'jam_selesai' => $jadwalPertama->jamPelajaran?->jam_selesai,
                'absensi_sudah_ada' => $absensiSudahAda,
            ];
        })
        ->filter()
        ->values();
    }

    private function ambilHariDariTanggal(string $tanggalAbsensi): ?Hari
    {
        $tanggal = Carbon::parse($tanggalAbsensi);

        $mapHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $namaHari = $mapHari[$tanggal->dayOfWeekIso] ?? null;

        if (!$namaHari) {
            return null;
        }

        return Hari::where('nama_hari', $namaHari)
            ->where('is_aktif', true)
            ->first();
    }
}