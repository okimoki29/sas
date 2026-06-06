<?php

namespace App\Http\Controllers\Admin\Rekap;

use App\Http\Controllers\Controller;
use App\Models\DetailAbsensiSiswa;
use App\Models\Kelas;
use App\Models\Semester;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapSiswaController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $kelasId = $request->query('kelas_id');
        $siswaId = $request->query('siswa_id');

        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $dataSiswa = collect();

        if (!empty($kelasId)) {
            $dataSiswa = Siswa::where('kelas_id', $kelasId)
                ->where('is_aktif', true)
                ->orderBy('nama_siswa')
                ->get();
        }

        $semester = null;
        $kelas = null;
        $siswa = null;
        $ringkasanMasuk = null;
        $ringkasanKeluar = null;
        $riwayatAbsensi = collect();
        $rekapBulanan = collect();
        $grafikKehadiran = [];

        if (!empty($semesterId) && !empty($siswaId)) {
            $semester = Semester::with('tahunAjaran')->find($semesterId);
            $siswa = Siswa::with('kelas')->find($siswaId);

            if ($siswa) {
                $kelas = $siswa->kelas;
            }

            if ($semester && $siswa) {
                $riwayatAbsensi = DetailAbsensiSiswa::query()
                    ->select([
                        'detail_absensi_siswa.id',
                        'detail_absensi_siswa.status_kehadiran',
                        'detail_absensi_siswa.catatan',
                        'absensi_harian.id as absensi_harian_id',
                        'absensi_harian.tanggal_absensi',
                        'absensi_harian.waktu_masuk',
                        'absensi_harian.waktu_keluar',
                        'absensi_harian.catatan as catatan_masuk',
                        'absensi_harian.catatan_keluar',
                        'detail_absensi_pulang.status_pulang',
                        'detail_absensi_pulang.jam_pulang_awal',
                        'detail_absensi_pulang.catatan as catatan_pulang',
                    ])
                    ->join('absensi_harian', 'detail_absensi_siswa.absensi_harian_id', '=', 'absensi_harian.id')
                    ->leftJoin('detail_absensi_pulang', function ($join) {
                        $join->on('detail_absensi_pulang.absensi_harian_id', '=', 'absensi_harian.id')
                            ->on('detail_absensi_pulang.siswa_id', '=', 'detail_absensi_siswa.siswa_id');
                    })
                    ->where('detail_absensi_siswa.siswa_id', $siswa->id)
                    ->where('absensi_harian.semester_id', $semester->id)
                    ->whereBetween('absensi_harian.tanggal_absensi', [
                        $semester->tanggal_mulai,
                        $semester->tanggal_selesai,
                    ])
                    ->orderBy('absensi_harian.tanggal_absensi')
                    ->get();

                $ringkasanMasuk = [
                    'hadir' => $riwayatAbsensi->where('status_kehadiran', 'hadir')->count(),
                    'sakit' => $riwayatAbsensi->where('status_kehadiran', 'sakit')->count(),
                    'izin' => $riwayatAbsensi->where('status_kehadiran', 'izin')->count(),
                    'alpha' => $riwayatAbsensi->where('status_kehadiran', 'alpha')->count(),
                ];

                $ringkasanKeluar = [
                    'pulang' => $riwayatAbsensi->where('status_pulang', 'pulang')->count(),
                    'pulang_awal' => $riwayatAbsensi->where('status_pulang', 'pulang_awal')->count(),
                    'tidak_tercatat' => $riwayatAbsensi->where('status_pulang', 'tidak_tercatat')->count(),
                ];

                $rekapBulanan = DetailAbsensiSiswa::query()
                    ->selectRaw("
                        DATE_FORMAT(absensi_harian.tanggal_absensi, '%Y-%m') as bulan_key,
                        SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as hadir,
                        SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as sakit,
                        SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as izin,
                        SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'alpha' THEN 1 ELSE 0 END) as alpha,
                        SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'pulang' THEN 1 ELSE 0 END) as pulang,
                        SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'pulang_awal' THEN 1 ELSE 0 END) as pulang_awal,
                        SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'tidak_tercatat' THEN 1 ELSE 0 END) as tidak_tercatat
                    ")
                    ->join('absensi_harian', 'detail_absensi_siswa.absensi_harian_id', '=', 'absensi_harian.id')
                    ->leftJoin('detail_absensi_pulang', function ($join) {
                        $join->on('detail_absensi_pulang.absensi_harian_id', '=', 'absensi_harian.id')
                            ->on('detail_absensi_pulang.siswa_id', '=', 'detail_absensi_siswa.siswa_id');
                    })
                    ->where('detail_absensi_siswa.siswa_id', $siswa->id)
                    ->where('absensi_harian.semester_id', $semester->id)
                    ->whereBetween('absensi_harian.tanggal_absensi', [
                        $semester->tanggal_mulai,
                        $semester->tanggal_selesai,
                    ])
                    ->groupBy('bulan_key')
                    ->orderBy('bulan_key')
                    ->get()
                    ->map(function ($item) {
                        $item->bulan_label = Carbon::createFromFormat('Y-m', $item->bulan_key)->translatedFormat('F Y');
                        return $item;
                    });

                $grafikKehadiran = [
                    ['label' => 'Hadir', 'nilai' => $ringkasanMasuk['hadir']],
                    ['label' => 'Sakit', 'nilai' => $ringkasanMasuk['sakit']],
                    ['label' => 'Izin', 'nilai' => $ringkasanMasuk['izin']],
                    ['label' => 'Alpha', 'nilai' => $ringkasanMasuk['alpha']],
                ];
            }
        }

        return view('admin.rekap.siswa.index', compact(
            'dataSemester',
            'dataKelas',
            'dataSiswa',
            'semesterId',
            'kelasId',
            'siswaId',
            'semester',
            'kelas',
            'siswa',
            'ringkasanMasuk',
            'ringkasanKeluar',
            'riwayatAbsensi',
            'rekapBulanan',
            'grafikKehadiran'
        ));
    }

    public function exportPdf(Request $request)
    {
        $semesterId = $request->query('semester_id');
        $kelasId = $request->query('kelas_id');
        $siswaId = $request->query('siswa_id');

        if (empty($semesterId) || empty($siswaId)) {
            return redirect()
                ->route('admin.rekap.siswa.index')
                ->with('success', 'Pilih semester dan siswa terlebih dahulu sebelum export PDF.');
        }

        $semester = Semester::with('tahunAjaran')->findOrFail($semesterId);
        $siswa = Siswa::with('kelas')->findOrFail($siswaId);
        $kelas = $siswa->kelas;

        $riwayatAbsensi = DetailAbsensiSiswa::query()
            ->select([
                'detail_absensi_siswa.id',
                'detail_absensi_siswa.status_kehadiran',
                'detail_absensi_siswa.catatan',
                'absensi_harian.id as absensi_harian_id',
                'absensi_harian.tanggal_absensi',
                'absensi_harian.waktu_masuk',
                'absensi_harian.waktu_keluar',
                'absensi_harian.catatan as catatan_masuk',
                'absensi_harian.catatan_keluar',
                'detail_absensi_pulang.status_pulang',
                'detail_absensi_pulang.jam_pulang_awal',
                'detail_absensi_pulang.catatan as catatan_pulang',
            ])
            ->join('absensi_harian', 'detail_absensi_siswa.absensi_harian_id', '=', 'absensi_harian.id')
            ->leftJoin('detail_absensi_pulang', function ($join) {
                $join->on('detail_absensi_pulang.absensi_harian_id', '=', 'absensi_harian.id')
                    ->on('detail_absensi_pulang.siswa_id', '=', 'detail_absensi_siswa.siswa_id');
            })
            ->where('detail_absensi_siswa.siswa_id', $siswa->id)
            ->where('absensi_harian.semester_id', $semester->id)
            ->whereBetween('absensi_harian.tanggal_absensi', [
                $semester->tanggal_mulai,
                $semester->tanggal_selesai,
            ])
            ->orderBy('absensi_harian.tanggal_absensi')
            ->get();

        $ringkasanMasuk = [
            'hadir' => $riwayatAbsensi->where('status_kehadiran', 'hadir')->count(),
            'sakit' => $riwayatAbsensi->where('status_kehadiran', 'sakit')->count(),
            'izin' => $riwayatAbsensi->where('status_kehadiran', 'izin')->count(),
            'alpha' => $riwayatAbsensi->where('status_kehadiran', 'alpha')->count(),
        ];

        $ringkasanKeluar = [
            'pulang' => $riwayatAbsensi->where('status_pulang', 'pulang')->count(),
            'pulang_awal' => $riwayatAbsensi->where('status_pulang', 'pulang_awal')->count(),
            'tidak_tercatat' => $riwayatAbsensi->where('status_pulang', 'tidak_tercatat')->count(),
        ];

        $rekapBulanan = DetailAbsensiSiswa::query()
            ->selectRaw("
                DATE_FORMAT(absensi_harian.tanggal_absensi, '%Y-%m') as bulan_key,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'alpha' THEN 1 ELSE 0 END) as alpha,
                SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'pulang' THEN 1 ELSE 0 END) as pulang,
                SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'pulang_awal' THEN 1 ELSE 0 END) as pulang_awal,
                SUM(CASE WHEN detail_absensi_pulang.status_pulang = 'tidak_tercatat' THEN 1 ELSE 0 END) as tidak_tercatat
            ")
            ->join('absensi_harian', 'detail_absensi_siswa.absensi_harian_id', '=', 'absensi_harian.id')
            ->leftJoin('detail_absensi_pulang', function ($join) {
                $join->on('detail_absensi_pulang.absensi_harian_id', '=', 'absensi_harian.id')
                    ->on('detail_absensi_pulang.siswa_id', '=', 'detail_absensi_siswa.siswa_id');
            })
            ->where('detail_absensi_siswa.siswa_id', $siswa->id)
            ->where('absensi_harian.semester_id', $semester->id)
            ->whereBetween('absensi_harian.tanggal_absensi', [
                $semester->tanggal_mulai,
                $semester->tanggal_selesai,
            ])
            ->groupBy('bulan_key')
            ->orderBy('bulan_key')
            ->get()
            ->map(function ($item) {
                $item->bulan_label = Carbon::createFromFormat('Y-m', $item->bulan_key)->translatedFormat('F Y');
                return $item;
            });

        $pdf = Pdf::loadView('admin.rekap.siswa.pdf', compact(
            'semester',
            'kelas',
            'siswa',
            'ringkasanMasuk',
            'ringkasanKeluar',
            'rekapBulanan',
            'riwayatAbsensi'
        ))->setPaper('a4', 'landscape');

        $namaFile = 'rekap-siswa-' . $siswa->nis . '-' . $semester->nama_semester . '.pdf';

        return $pdf->download($namaFile);
    }
}