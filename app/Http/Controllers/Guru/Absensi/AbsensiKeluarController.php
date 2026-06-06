<?php

namespace App\Http\Controllers\Guru\Absensi;

use App\Http\Controllers\Controller;
use App\Models\AbsensiHarian;
use App\Models\DetailAbsensiPulang;
use App\Models\Guru;
use App\Models\Hari;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Semester;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AbsensiKeluarController extends Controller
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
        $guruTerakhirAkademik = null;
        $pesanValidasiJadwal = null;
        $absensiHarian = null;

        $tanggalHariIni = Carbon::today()->toDateString();
        $labelHariIni = Carbon::today()->translatedFormat('l, d F Y');

        $dataPengingatHariIni = $this->ambilPengingatAbsensiKeluarHarian($tanggalHariIni);

        $tugasGuruDipilihHariIni = collect();

        if (!empty($guruId)) {
            $tugasGuruDipilihHariIni = $dataPengingatHariIni
                ->where('guru_id', (int) $guruId)
                ->values();
        }

        if (!empty($kelasId) && !empty($tanggalAbsensi)) {
            $guruTerakhirAkademik = $this->ambilGuruTerakhirAkademik((int) $kelasId, $tanggalAbsensi);

            if (!$guruTerakhirAkademik) {
                $pesanValidasiJadwal = 'Tidak ditemukan jadwal pelajaran akademik terakhir untuk kelas dan tanggal tersebut.';
            } else {
                $absensiHarian = AbsensiHarian::with([
                    'kelas',
                    'guruMasuk',
                    'guruKeluar',
                    'detailAbsensiSiswa.siswa',
                    'detailAbsensiPulang',
                ])
                    ->where('kelas_id', $kelasId)
                    ->whereDate('tanggal_absensi', $tanggalAbsensi)
                    ->first();

                if ($absensiHarian) {
                    $dataSiswa = $absensiHarian->detailAbsensiSiswa
                        ->map(fn ($item) => $item->siswa)
                        ->filter()
                        ->values();
                }
            }
        }

        return view('guru.absensi.absensi-keluar.index', compact(
            'dataGuru',
            'dataKelas',
            'semesterAktif',
            'guruId',
            'kelasId',
            'tanggalAbsensi',
            'dataSiswa',
            'guruTerakhirAkademik',
            'pesanValidasiJadwal',
            'absensiHarian',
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
            'catatan_keluar' => ['nullable', 'string'],

            'status_pulang' => ['required', 'array', 'min:1'],
            'status_pulang.*' => ['required', 'in:pulang,pulang_awal,tidak_tercatat'],

            'jam_pulang_awal' => ['nullable', 'array'],
            'catatan_pulang' => ['nullable', 'array'],

            /*
            |--------------------------------------------------------------------------
            | Tambahan untuk koreksi siswa Alpha menjadi Terlambat
            |--------------------------------------------------------------------------
            | Dipakai ketika saat absensi masuk siswa tercatat alpha,
            | tetapi ternyata hadir di jam berikutnya.
            */
            'koreksi_alpha' => ['nullable', 'array'],
            'koreksi_alpha.*' => ['nullable', 'in:tetap_alpha,terlambat'],
            'jam_datang_terlambat' => ['nullable', 'array'],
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

        $guruTerakhirAkademik = $this->ambilGuruTerakhirAkademik(
            (int) $dataValid['kelas_id'],
            $dataValid['tanggal_absensi']
        );

        if (!$guruTerakhirAkademik) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'kelas_id' => 'Tidak ditemukan jadwal pelajaran akademik terakhir untuk kelas dan tanggal tersebut.',
                ]);
        }

        if ((int) $guruTerakhirAkademik->id !== (int) $dataValid['guru_id']) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'guru_id' => 'Guru yang dipilih bukan guru terakhir akademik pada hari tersebut.',
                ]);
        }

        $absensiHarian = AbsensiHarian::with('detailAbsensiSiswa')
            ->where('kelas_id', $dataValid['kelas_id'])
            ->whereDate('tanggal_absensi', $dataValid['tanggal_absensi'])
            ->first();

        if (!$absensiHarian) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_absensi' => 'Absensi masuk untuk kelas ini pada tanggal tersebut belum ada.',
                ]);
        }

        if (!empty($absensiHarian->guru_keluar_id)) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_absensi' => 'Absensi keluar untuk kelas ini pada tanggal tersebut sudah dibuat.',
                ]);
        }

        $idSiswaMasuk = $absensiHarian->detailAbsensiSiswa
            ->pluck('siswa_id')
            ->map(fn ($id) => (string) $id)
            ->values()
            ->toArray();

        $idSiswaForm = collect(array_keys($dataValid['status_pulang']))
            ->map(fn ($id) => (string) $id)
            ->values()
            ->toArray();

        sort($idSiswaMasuk);
        sort($idSiswaForm);

        if ($idSiswaMasuk != $idSiswaForm) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'status_pulang' => 'Data status pulang siswa tidak lengkap atau tidak sesuai dengan kelas terpilih.',
                ]);
        }

        foreach ($absensiHarian->detailAbsensiSiswa as $detailMasuk) {
            $siswaId = (string) $detailMasuk->siswa_id;
            $statusMasuk = $detailMasuk->status_kehadiran;
            $statusPulang = $dataValid['status_pulang'][$siswaId] ?? null;
            $jamPulangAwal = $dataValid['jam_pulang_awal'][$siswaId] ?? null;

            if ($statusMasuk === 'hadir' && $statusPulang === 'pulang_awal' && empty($jamPulangAwal)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        "jam_pulang_awal.$siswaId" => 'Jam pulang awal wajib diisi jika status pulang adalah pulang awal.',
                    ]);
            }

            if ($statusMasuk === 'alpha') {
                $koreksiAlpha = $dataValid['koreksi_alpha'][$siswaId] ?? 'tetap_alpha';
                $jamDatangTerlambat = $dataValid['jam_datang_terlambat'][$siswaId] ?? null;

                if ($koreksiAlpha === 'terlambat' && empty($jamDatangTerlambat)) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            "jam_datang_terlambat.$siswaId" => 'Jam datang wajib diisi jika siswa Alpha dikoreksi menjadi Terlambat.',
                        ]);
                }
            }
        }

        DB::transaction(function () use ($absensiHarian, $dataValid) {
            $absensiHarian->update([
                'guru_keluar_id' => $dataValid['guru_id'],
                'waktu_keluar' => now()->format('H:i:s'),
                'catatan_keluar' => $dataValid['catatan_keluar'] ?? null,
            ]);

            foreach ($absensiHarian->detailAbsensiSiswa as $detailMasuk) {
                $siswaId = (string) $detailMasuk->siswa_id;
                $statusMasuk = $detailMasuk->status_kehadiran;

                $statusPulang = $dataValid['status_pulang'][$siswaId] ?? 'tidak_tercatat';
                $jamPulangAwal = $dataValid['jam_pulang_awal'][$siswaId] ?? null;
                $catatanPulang = $dataValid['catatan_pulang'][$siswaId] ?? null;

                if ($statusMasuk === 'alpha') {
                    $koreksiAlpha = $dataValid['koreksi_alpha'][$siswaId] ?? 'tetap_alpha';
                    $jamDatangTerlambat = $dataValid['jam_datang_terlambat'][$siswaId] ?? null;

                    if ($koreksiAlpha === 'terlambat') {
                        $detailMasuk->update([
                            'status_kehadiran' => 'terlambat',
                            'catatan' => 'Datang jam ' . $jamDatangTerlambat,
                        ]);

                        $statusMasuk = 'terlambat';

                        if (empty($catatanPulang)) {
                            $catatanPulang = 'Siswa awalnya Alpha, lalu dikoreksi menjadi Terlambat. Datang jam ' . $jamDatangTerlambat . '.';
                        }
                    }
                }

                if (in_array($statusMasuk, ['sakit', 'izin', 'alpha'], true)) {
                    $statusPulang = 'tidak_tercatat';
                    $jamPulangAwal = null;

                    if (empty($catatanPulang)) {
                        $catatanPulang = 'Tidak hadir saat absensi masuk (' . ucfirst($statusMasuk) . ').';
                    }
                }

                DetailAbsensiPulang::create([
                    'absensi_harian_id' => $absensiHarian->id,
                    'siswa_id' => $detailMasuk->siswa_id,
                    'status_pulang' => $statusPulang,
                    'jam_pulang_awal' => $statusPulang === 'pulang_awal' ? $jamPulangAwal : null,
                    'catatan' => $catatanPulang,
                ]);
            }
        });

        return redirect()
            ->route('guru.absensi.absensi-keluar.show', $absensiHarian)
            ->with('success', 'Absensi keluar berhasil disimpan.');
    }

    public function show(AbsensiHarian $absensiHarian): View
    {
        $absensiHarian->load([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'guruKeluar',
            'detailAbsensiPulang.siswa',
        ]);

        return view('guru.absensi.absensi-keluar.show', compact('absensiHarian'));
    }

    private function ambilGuruTerakhirAkademik(int $kelasId, string $tanggalAbsensi): ?Guru
    {
        $hari = $this->ambilHariDariTanggal($tanggalAbsensi);

        if (!$hari) {
            return null;
        }

        $jadwalTerakhir = JadwalPelajaran::query()
            ->select('jadwal_pelajaran.*')
            ->with(['guru', 'jamPelajaran'])
            ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
            ->where('jadwal_pelajaran.kelas_id', $kelasId)
            ->where('jadwal_pelajaran.hari_id', $hari->id)
            ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
            ->where('jadwal_pelajaran.is_aktif', true)
            ->orderByDesc('jam_pelajaran.nomor_jam')
            ->first();

        return $jadwalTerakhir?->guru;
    }

    private function ambilPengingatAbsensiKeluarHarian(string $tanggalAbsensi): Collection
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
            $jadwalTerakhir = JadwalPelajaran::query()
                ->select('jadwal_pelajaran.*')
                ->with(['guru', 'jamPelajaran'])
                ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
                ->where('jadwal_pelajaran.kelas_id', $kelas->id)
                ->where('jadwal_pelajaran.hari_id', $hari->id)
                ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
                ->where('jadwal_pelajaran.is_aktif', true)
                ->orderByDesc('jam_pelajaran.nomor_jam')
                ->first();

            if (!$jadwalTerakhir || !$jadwalTerakhir->guru) {
                return null;
            }

            $absensiHarian = AbsensiHarian::where('kelas_id', $kelas->id)
                ->whereDate('tanggal_absensi', $tanggalAbsensi)
                ->first();

            return (object) [
                'kelas_id' => $kelas->id,
                'nama_kelas' => $kelas->nama_kelas,
                'tingkat' => $kelas->tingkat,
                'guru_id' => $jadwalTerakhir->guru->id,
                'nama_guru' => $jadwalTerakhir->guru->nama_guru,
                'nomor_jam' => $jadwalTerakhir->jamPelajaran?->nomor_jam,
                'jam_mulai' => $jadwalTerakhir->jamPelajaran?->jam_mulai,
                'jam_selesai' => $jadwalTerakhir->jamPelajaran?->jam_selesai,
                'absensi_masuk_sudah_ada' => !is_null($absensiHarian),
                'absensi_keluar_sudah_ada' => !is_null($absensiHarian?->guru_keluar_id),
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