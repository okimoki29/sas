<?php

namespace App\Http\Controllers\Guru\Jurnal;

use App\Http\Controllers\Controller;
use App\Models\DetailJurnalSiswa;
use App\Models\Guru;
use App\Models\Hari;
use App\Models\JadwalPelajaran;
use App\Models\JurnalMengajar;
use App\Models\Kelas;
use App\Models\Semester;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JurnalMengajarController extends Controller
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
        $tanggalJurnal = $request->query('tanggal_jurnal');

        $dataSiswaKelas = collect();
        $dataJadwalTersedia = collect();
        $dataGrupJadwalTersedia = collect();
        $pesanValidasi = null;
        $dataJurnalHariIni = collect();

        $tanggalHariIni = Carbon::today()->toDateString();
        $labelHariIni = Carbon::today()->translatedFormat('l, d F Y');

        $dataPengingatHariIni = $this->ambilPengingatJurnalHarian($tanggalHariIni);

        $tugasGuruDipilihHariIni = collect();

        if (!empty($guruId)) {
            $tugasGuruDipilihHariIni = $dataPengingatHariIni
                ->where('guru_id', (int) $guruId)
                ->sortBy([
                    ['nama_kelas', 'asc'],
                    ['nomor_jam_mulai', 'asc'],
                    ['nama_mata_pelajaran', 'asc'],
                ])
                ->values();
        }

        if (!empty($guruId) && !empty($kelasId) && !empty($tanggalJurnal)) {
            $hari = $this->ambilHariDariTanggal($tanggalJurnal);

            if (!$hari) {
                $pesanValidasi = 'Hari dari tanggal jurnal tidak ditemukan.';
            } else {
                $dataSiswaKelas = Siswa::where('kelas_id', $kelasId)
                    ->where('is_aktif', true)
                    ->orderBy('nama_siswa')
                    ->get();

                $dataJadwalTersedia = JadwalPelajaran::with([
                    'kelas',
                    'hari',
                    'jamPelajaran',
                    'guru',
                    'mataPelajaran',
                ])
                    ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
                    ->where('jadwal_pelajaran.guru_id', $guruId)
                    ->where('jadwal_pelajaran.kelas_id', $kelasId)
                    ->where('jadwal_pelajaran.hari_id', $hari->id)
                    ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
                    ->where('jadwal_pelajaran.is_aktif', true)
                    ->orderBy('jam_pelajaran.nomor_jam')
                    ->select('jadwal_pelajaran.*')
                    ->get();

                if ($dataJadwalTersedia->isEmpty()) {
                    $pesanValidasi = 'Tidak ditemukan jadwal pelajaran yang cocok untuk guru, kelas, dan tanggal tersebut.';
                } else {
                    $semuaGrupJadwal = $this->grupkanJadwalUntukJurnal($dataJadwalTersedia);

                    $dataGrupJadwalTersedia = $semuaGrupJadwal
                        ->filter(function ($grup) use ($tanggalJurnal) {
                            return $this->jadwalSudahBolehDiisi($grup, $tanggalJurnal);
                        })
                        ->filter(function ($grup) use ($tanggalJurnal) {
                            return ! $this->jurnalSudahAdaUntukGrup($grup, $tanggalJurnal);
                        })
                        ->values();

                    if ($dataGrupJadwalTersedia->isEmpty()) {
                        $adaJadwalSudahWaktu = $semuaGrupJadwal
                            ->filter(function ($grup) use ($tanggalJurnal) {
                                return $this->jadwalSudahBolehDiisi($grup, $tanggalJurnal);
                            })
                            ->isNotEmpty();

                        if ($adaJadwalSudahWaktu) {
                            $pesanValidasi = 'Semua jurnal untuk jadwal yang sudah dimulai pada tanggal tersebut sudah dibuat.';
                        } else {
                            $pesanValidasi = 'Belum ada jadwal pelajaran yang bisa diisi. Jurnal hanya muncul jika jam pelajaran sudah dimulai.';
                        }
                    }
                }

                $dataJurnalHariIni = JurnalMengajar::with([
                    'jadwalPelajaran.hari',
                    'jadwalPelajaran.jamPelajaran',
                    'guru',
                    'kelas',
                    'mataPelajaran',
                    'detailJurnalSiswa.siswa',
                ])
                    ->where('guru_id', $guruId)
                    ->where('kelas_id', $kelasId)
                    ->whereDate('tanggal_jurnal', $tanggalJurnal)
                    ->orderBy('mata_pelajaran_id')
                    ->orderBy('jadwal_pelajaran_id')
                    ->get();
            }
        }

        return view('guru.jurnal.jurnal-mengajar.index', compact(
            'dataGuru',
            'dataKelas',
            'semesterAktif',
            'guruId',
            'kelasId',
            'tanggalJurnal',
            'dataSiswaKelas',
            'dataJadwalTersedia',
            'dataGrupJadwalTersedia',
            'pesanValidasi',
            'dataJurnalHariIni',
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
            'tanggal_jurnal' => ['required', 'date'],
            'jurnal' => ['required', 'array', 'min:1'],
            'jurnal.*.jadwal_pelajaran_id' => ['required', 'exists:jadwal_pelajaran,id'],
            'jurnal.*.materi' => ['required', 'string'],
            'jurnal.*.kegiatan_pembelajaran' => ['required', 'string'],
            'jurnal.*.catatan' => ['nullable', 'string'],
            'jurnal.*.detail_siswa' => ['nullable', 'array'],
            'jurnal.*.detail_siswa.*.siswa_id' => ['required_with:jurnal.*.detail_siswa', 'exists:siswa,id'],
            'jurnal.*.detail_siswa.*.status_keikutsertaan' => ['required_with:jurnal.*.detail_siswa', 'in:bolos,izin_keluar,terlambat,tidak_masuk_kelas'],
            'jurnal.*.detail_siswa.*.keterangan' => ['nullable', 'string'],
        ]);

        $semesterAktif = Semester::where('is_aktif', true)->first();

        if (!$semesterAktif) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_jurnal' => 'Belum ada semester aktif. Atur periode aktif terlebih dahulu.',
                ]);
        }

        $hari = $this->ambilHariDariTanggal($dataValid['tanggal_jurnal']);

        if (!$hari) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'tanggal_jurnal' => 'Hari dari tanggal jurnal tidak ditemukan.',
                ]);
        }

        DB::beginTransaction();

        try {
            foreach ($dataValid['jurnal'] as $index => $item) {
                $jadwalAnchor = JadwalPelajaran::with([
                    'guru',
                    'kelas',
                    'mataPelajaran',
                    'hari',
                    'jamPelajaran',
                ])->findOrFail($item['jadwal_pelajaran_id']);

                if ($jadwalAnchor->jenis_jadwal !== 'pelajaran') {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Jurnal hanya boleh dibuat untuk jadwal jenis pelajaran.',
                    ]);
                }

                if ((int) $jadwalAnchor->guru_id !== (int) $dataValid['guru_id']) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Guru tidak sesuai dengan jadwal pelajaran yang dipilih.',
                    ]);
                }

                if ((int) $jadwalAnchor->kelas_id !== (int) $dataValid['kelas_id']) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Kelas tidak sesuai dengan jadwal pelajaran yang dipilih.',
                    ]);
                }

                if ((int) $jadwalAnchor->hari_id !== (int) $hari->id) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Tanggal jurnal tidak sesuai dengan hari pada jadwal pelajaran.',
                    ]);
                }

                $dataJadwalHariItu = JadwalPelajaran::with(['jamPelajaran', 'hari', 'guru', 'kelas', 'mataPelajaran'])
                    ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
                    ->where('jadwal_pelajaran.guru_id', $dataValid['guru_id'])
                    ->where('jadwal_pelajaran.kelas_id', $dataValid['kelas_id'])
                    ->where('jadwal_pelajaran.hari_id', $hari->id)
                    ->where('jadwal_pelajaran.mata_pelajaran_id', $jadwalAnchor->mata_pelajaran_id)
                    ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
                    ->where('jadwal_pelajaran.is_aktif', true)
                    ->orderBy('jam_pelajaran.nomor_jam')
                    ->select('jadwal_pelajaran.*')
                    ->get();

                $grupJadwal = $this->grupkanJadwalUntukJurnal($dataJadwalHariItu);

                $grupTerpilih = $grupJadwal->first(function ($grup) use ($jadwalAnchor) {
                    return in_array($jadwalAnchor->id, $grup['slot_ids'], true);
                });

                if (!$grupTerpilih) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Grup jadwal untuk jurnal tidak ditemukan.',
                    ]);
                }

                if (! $this->jadwalSudahBolehDiisi($grupTerpilih, $dataValid['tanggal_jurnal'])) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Jurnal belum bisa diisi karena jam pelajaran belum dimulai.',
                    ]);
                }

                $sudahAda = JurnalMengajar::where('guru_id', $dataValid['guru_id'])
                    ->where('kelas_id', $dataValid['kelas_id'])
                    ->where('mata_pelajaran_id', $jadwalAnchor->mata_pelajaran_id)
                    ->whereDate('tanggal_jurnal', $dataValid['tanggal_jurnal'])
                    ->exists();

                if ($sudahAda) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.jadwal_pelajaran_id" => 'Jurnal untuk mata pelajaran ini pada tanggal tersebut sudah dibuat.',
                    ]);
                }

                $detailSiswa = collect($item['detail_siswa'] ?? [])
                    ->filter(function ($detail) {
                        return !empty($detail['siswa_id']) && !empty($detail['status_keikutsertaan']);
                    })
                    ->values();

                $siswaIds = $detailSiswa->pluck('siswa_id')->map(fn ($id) => (int) $id)->all();

                if (count($siswaIds) !== count(array_unique($siswaIds))) {
                    throw ValidationException::withMessages([
                        "jurnal.{$index}.detail_siswa" => 'Satu siswa tidak boleh dicatat lebih dari sekali dalam satu jurnal.',
                    ]);
                }

                if (!empty($siswaIds)) {
                    $jumlahSiswaValid = Siswa::where('kelas_id', $dataValid['kelas_id'])
                        ->whereIn('id', $siswaIds)
                        ->count();

                    if ($jumlahSiswaValid !== count($siswaIds)) {
                        throw ValidationException::withMessages([
                            "jurnal.{$index}.detail_siswa" => 'Ada siswa yang tidak sesuai dengan kelas jurnal.',
                        ]);
                    }
                }

                $jurnalMengajar = JurnalMengajar::create([
                    'jadwal_pelajaran_id' => $grupTerpilih['jadwal_pelajaran_id'],
                    'guru_id' => $jadwalAnchor->guru_id,
                    'kelas_id' => $jadwalAnchor->kelas_id,
                    'mata_pelajaran_id' => $jadwalAnchor->mata_pelajaran_id,
                    'semester_id' => $semesterAktif->id,
                    'tanggal_jurnal' => $dataValid['tanggal_jurnal'],
                    'materi' => $item['materi'],
                    'kegiatan_pembelajaran' => $item['kegiatan_pembelajaran'],
                    'catatan' => $item['catatan'] ?? null,
                ]);

                foreach ($detailSiswa as $detail) {
                    DetailJurnalSiswa::create([
                        'jurnal_mengajar_id' => $jurnalMengajar->id,
                        'siswa_id' => $detail['siswa_id'],
                        'status_keikutsertaan' => $detail['status_keikutsertaan'],
                        'keterangan' => $detail['keterangan'] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('guru.jurnal.jurnal-mengajar.index', [
                    'guru_id' => $dataValid['guru_id'],
                    'kelas_id' => $dataValid['kelas_id'],
                    'tanggal_jurnal' => $dataValid['tanggal_jurnal'],
                ])
                ->with('success', 'Jurnal mengajar berhasil disimpan.');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jurnal mengajar gagal disimpan: ' . $e->getMessage());
        }
    }

    public function show(JurnalMengajar $jurnalMengajar): View
    {
        $jurnalMengajar->load([
            'jadwalPelajaran.hari',
            'jadwalPelajaran.jamPelajaran',
            'guru',
            'kelas',
            'mataPelajaran',
            'semester.tahunAjaran',
            'detailJurnalSiswa.siswa',
        ]);

        return view('guru.jurnal.jurnal-mengajar.show', compact('jurnalMengajar'));
    }

    private function ambilHariDariTanggal(string $tanggalJurnal): ?Hari
    {
        $tanggal = Carbon::parse($tanggalJurnal);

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

    private function grupkanJadwalUntukJurnal($dataJadwal)
    {
        $hasil = collect();
        $grupAktif = null;

        foreach ($dataJadwal as $jadwal) {
            $nomorJam = (int) optional($jadwal->jamPelajaran)->nomor_jam;

            if (!$grupAktif) {
                $grupAktif = [
                    'jadwal_pelajaran_id' => $jadwal->id,
                    'guru_id' => $jadwal->guru_id,
                    'kelas_id' => $jadwal->kelas_id,
                    'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
                    'hari_id' => $jadwal->hari_id,
                    'nama_hari' => optional($jadwal->hari)->nama_hari,
                    'nama_mata_pelajaran' => optional($jadwal->mataPelajaran)->nama_mata_pelajaran,
                    'nama_guru' => optional($jadwal->guru)->nama_guru,
                    'jam_mulai' => optional($jadwal->jamPelajaran)->jam_mulai,
                    'jam_selesai' => optional($jadwal->jamPelajaran)->jam_selesai,
                    'nomor_jam_mulai' => $nomorJam,
                    'nomor_jam_selesai' => $nomorJam,
                    'slot_ids' => [$jadwal->id],
                ];
                continue;
            }

            $isMapelSama = (int) $grupAktif['mata_pelajaran_id'] === (int) $jadwal->mata_pelajaran_id;
            $isGuruSama = (int) $grupAktif['guru_id'] === (int) $jadwal->guru_id;
            $isKelasSama = (int) $grupAktif['kelas_id'] === (int) $jadwal->kelas_id;
            $isHariSama = (int) $grupAktif['hari_id'] === (int) $jadwal->hari_id;
            $isBerkelanjutan = $nomorJam === ((int) $grupAktif['nomor_jam_selesai'] + 1);

            if ($isMapelSama && $isGuruSama && $isKelasSama && $isHariSama && $isBerkelanjutan) {
                $grupAktif['nomor_jam_selesai'] = $nomorJam;
                $grupAktif['jam_selesai'] = optional($jadwal->jamPelajaran)->jam_selesai;
                $grupAktif['slot_ids'][] = $jadwal->id;
            } else {
                $hasil->push($grupAktif);

                $grupAktif = [
                    'jadwal_pelajaran_id' => $jadwal->id,
                    'guru_id' => $jadwal->guru_id,
                    'kelas_id' => $jadwal->kelas_id,
                    'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
                    'hari_id' => $jadwal->hari_id,
                    'nama_hari' => optional($jadwal->hari)->nama_hari,
                    'nama_mata_pelajaran' => optional($jadwal->mataPelajaran)->nama_mata_pelajaran,
                    'nama_guru' => optional($jadwal->guru)->nama_guru,
                    'jam_mulai' => optional($jadwal->jamPelajaran)->jam_mulai,
                    'jam_selesai' => optional($jadwal->jamPelajaran)->jam_selesai,
                    'nomor_jam_mulai' => $nomorJam,
                    'nomor_jam_selesai' => $nomorJam,
                    'slot_ids' => [$jadwal->id],
                ];
            }
        }

        if ($grupAktif) {
            $hasil->push($grupAktif);
        }

        return $hasil->values();
    }

    private function ambilPengingatJurnalHarian(string $tanggalJurnal): Collection
    {
        $hari = $this->ambilHariDariTanggal($tanggalJurnal);

        if (!$hari) {
            return collect();
        }

        $dataJadwalHariIni = JadwalPelajaran::with([
            'kelas',
            'hari',
            'jamPelajaran',
            'guru',
            'mataPelajaran',
        ])
            ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
            ->where('jadwal_pelajaran.hari_id', $hari->id)
            ->where('jadwal_pelajaran.jenis_jadwal', 'pelajaran')
            ->where('jadwal_pelajaran.is_aktif', true)
            ->orderBy('jadwal_pelajaran.kelas_id')
            ->orderBy('jam_pelajaran.nomor_jam')
            ->orderBy('jadwal_pelajaran.guru_id')
            ->orderBy('jadwal_pelajaran.mata_pelajaran_id')
            ->select('jadwal_pelajaran.*')
            ->get();

        $dataGrup = $this->grupkanJadwalUntukJurnal($dataJadwalHariIni);

        $dataPengingat = $dataGrup->map(function ($grup) use ($tanggalJurnal) {
            $sudahDiisi = $this->jurnalSudahAdaUntukGrup($grup, $tanggalJurnal);
            $bolehDiisi = $this->jadwalSudahBolehDiisi($grup, $tanggalJurnal);

            return (object) [
                'jadwal_pelajaran_id' => $grup['jadwal_pelajaran_id'],
                'guru_id' => $grup['guru_id'],
                'kelas_id' => $grup['kelas_id'],
                'mata_pelajaran_id' => $grup['mata_pelajaran_id'],
                'nama_hari' => $grup['nama_hari'],
                'nama_kelas' => Kelas::find($grup['kelas_id'])?->nama_kelas ?? '-',
                'nama_mata_pelajaran' => $grup['nama_mata_pelajaran'],
                'nama_guru' => $grup['nama_guru'],
                'nomor_jam_mulai' => $grup['nomor_jam_mulai'],
                'nomor_jam_selesai' => $grup['nomor_jam_selesai'],
                'jam_mulai' => $grup['jam_mulai'],
                'jam_selesai' => $grup['jam_selesai'],
                'jurnal_sudah_ada' => $sudahDiisi,
                'boleh_diisi' => $bolehDiisi,
                'status_jurnal' => $sudahDiisi
                    ? 'sudah_diisi'
                    : ($bolehDiisi ? 'belum_diisi' : 'belum_dimulai'),
            ];
        });

        return $dataPengingat
            ->sortBy([
                ['nama_kelas', 'asc'],
                ['nomor_jam_mulai', 'asc'],
                ['nomor_jam_selesai', 'asc'],
                ['nama_guru', 'asc'],
                ['nama_mata_pelajaran', 'asc'],
            ])
            ->values();
    }

    private function jurnalSudahAdaUntukGrup(array $grup, string $tanggalJurnal): bool
    {
        return JurnalMengajar::where('guru_id', $grup['guru_id'])
            ->where('kelas_id', $grup['kelas_id'])
            ->where('mata_pelajaran_id', $grup['mata_pelajaran_id'])
            ->whereDate('tanggal_jurnal', $tanggalJurnal)
            ->exists();
    }

    private function jadwalSudahBolehDiisi(array $grup, string $tanggalJurnal): bool
    {
        $tanggal = Carbon::parse($tanggalJurnal)->startOfDay();
        $hariIni = Carbon::today();

        if ($tanggal->lt($hariIni)) {
            return true;
        }

        if ($tanggal->gt($hariIni)) {
            return false;
        }

        if (empty($grup['jam_mulai'])) {
            return false;
        }

        $jamMulai = Carbon::parse($tanggalJurnal . ' ' . $grup['jam_mulai']);

        return now()->greaterThanOrEqualTo($jamMulai);
    }
}