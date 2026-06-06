<?php

namespace App\Http\Controllers\Admin\Rekap;

use App\Http\Controllers\Controller;
use App\Models\AbsensiHarian;
use App\Models\Guru;
use App\Models\JurnalMengajar;
use App\Models\Kelas;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanSemesterController extends Controller
{
    public function index(Request $request): View
    {
        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $dataGuru = Guru::where('is_aktif', true)
            ->orderBy('nama_guru')
            ->get();

        return view('admin.rekap.laporan-semester.index', compact(
            'dataSemester',
            'dataKelas',
            'dataGuru'
        ));
    }

    public function cetakAbsensi(Request $request): View
    {
        $request->validate([
            'semester_id' => ['required', 'exists:semester,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
        ]);

        $semester = Semester::with('tahunAjaran')
            ->findOrFail($request->semester_id);

        $kelas = null;

        if ($request->filled('kelas_id')) {
            $kelas = Kelas::findOrFail($request->kelas_id);
        }

        $query = AbsensiHarian::with([
            'kelas',
            'semester.tahunAjaran',
            'guruMasuk',
            'guruKeluar',
            'detailAbsensiSiswa.siswa',
            'detailAbsensiPulang.siswa',
        ])
            ->where('semester_id', $semester->id)
            ->orderBy('tanggal_absensi')
            ->orderBy('kelas_id');

        if ($kelas) {
            $query->where('kelas_id', $kelas->id);
        }

        $dataAbsensi = $query->get();

        return view('admin.rekap.laporan-semester.cetak-absensi', compact(
            'semester',
            'kelas',
            'dataAbsensi'
        ));
    }

    public function cetakJurnal(Request $request): View
    {
        $request->validate([
            'semester_id' => ['required', 'exists:semester,id'],
            'guru_id' => ['nullable', 'exists:guru,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
        ]);

        $semester = Semester::with('tahunAjaran')
            ->findOrFail($request->semester_id);

        $guru = null;
        $kelas = null;

        if ($request->filled('guru_id')) {
            $guru = Guru::findOrFail($request->guru_id);
        }

        if ($request->filled('kelas_id')) {
            $kelas = Kelas::findOrFail($request->kelas_id);
        }

        $query = JurnalMengajar::with([
            'semester.tahunAjaran',
            'kelas',
            'guru',
            'mataPelajaran',
            'jadwalPelajaran.jamPelajaran',
        ])
            ->where('semester_id', $semester->id)
            ->orderBy('tanggal_jurnal')
            ->orderBy('kelas_id')
            ->orderBy('guru_id');

        if ($guru) {
            $query->where('guru_id', $guru->id);
        }

        if ($kelas) {
            $query->where('kelas_id', $kelas->id);
        }

        $dataJurnal = $query->get();

        return view('admin.rekap.laporan-semester.cetak-jurnal', compact(
            'semester',
            'guru',
            'kelas',
            'dataJurnal'
        ));
    }
}