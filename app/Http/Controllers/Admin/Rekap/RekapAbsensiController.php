<?php

namespace App\Http\Controllers\Admin\Rekap;

use App\Http\Controllers\Controller;
use App\Models\AbsensiHarian;
use App\Models\Kelas;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekapAbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $kelasId = $request->query('kelas_id');
        $bulan = $request->query('bulan');

        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $query = AbsensiHarian::with([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'guruKeluar',
        ])
            ->withCount([
                'detailAbsensiSiswa',
                'detailAbsensiPulang',
            ])
            ->orderByDesc('tanggal_absensi')
            ->orderByDesc('id');

        if (!empty($semesterId)) {
            $query->where('semester_id', $semesterId);
        }

        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }

        if (!empty($bulan)) {
            [$tahun, $bulanAngka] = explode('-', $bulan);
            $query->whereYear('tanggal_absensi', $tahun)
                ->whereMonth('tanggal_absensi', $bulanAngka);
        }

        $dataRekapAbsensi = $query->paginate(15)->withQueryString();

        return view('admin.rekap.absensi.index', compact(
            'dataSemester',
            'dataKelas',
            'semesterId',
            'kelasId',
            'bulan',
            'dataRekapAbsensi'
        ));
    }

    public function cetak(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $kelasId = $request->query('kelas_id');
        $bulan = $request->query('bulan');

        $semester = null;
        $kelas = null;

        if (!empty($semesterId)) {
            $semester = Semester::with('tahunAjaran')->find($semesterId);
        }

        if (!empty($kelasId)) {
            $kelas = Kelas::find($kelasId);
        }

        $query = AbsensiHarian::with([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'guruKeluar',
        ])
            ->withCount([
                'detailAbsensiSiswa',
                'detailAbsensiPulang',
            ])
            ->orderBy('tanggal_absensi')
            ->orderBy('kelas_id');

        if (!empty($semesterId)) {
            $query->where('semester_id', $semesterId);
        }

        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }

        if (!empty($bulan)) {
            [$tahun, $bulanAngka] = explode('-', $bulan);
            $query->whereYear('tanggal_absensi', $tahun)
                ->whereMonth('tanggal_absensi', $bulanAngka);
        }

        $dataRekapAbsensi = $query->get();

        return view('admin.rekap.absensi.cetak', compact(
            'dataRekapAbsensi',
            'semester',
            'kelas',
            'bulan'
        ));
    }

    public function show(AbsensiHarian $absensiHarian): View
    {
        $absensiHarian->load([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'guruKeluar',
            'detailAbsensiSiswa' => function ($query) {
                $query->with('siswa')->orderBy('siswa_id');
            },
            'detailAbsensiPulang' => function ($query) {
                $query->with('siswa')->orderBy('siswa_id');
            },
        ]);

        $previousAbsensi = AbsensiHarian::query()
            ->where(function ($query) use ($absensiHarian) {
                $query->whereDate('tanggal_absensi', '<', $absensiHarian->tanggal_absensi)
                    ->orWhere(function ($subQuery) use ($absensiHarian) {
                        $subQuery->whereDate('tanggal_absensi', $absensiHarian->tanggal_absensi)
                            ->where('id', '<', $absensiHarian->id);
                    });
            })
            ->orderByDesc('tanggal_absensi')
            ->orderByDesc('id')
            ->first();

        $nextAbsensi = AbsensiHarian::query()
            ->where(function ($query) use ($absensiHarian) {
                $query->whereDate('tanggal_absensi', '>', $absensiHarian->tanggal_absensi)
                    ->orWhere(function ($subQuery) use ($absensiHarian) {
                        $subQuery->whereDate('tanggal_absensi', $absensiHarian->tanggal_absensi)
                            ->where('id', '>', $absensiHarian->id);
                    });
            })
            ->orderBy('tanggal_absensi')
            ->orderBy('id')
            ->first();

        return view('admin.rekap.absensi.show', compact(
            'absensiHarian',
            'previousAbsensi',
            'nextAbsensi'
        ));
    }
}