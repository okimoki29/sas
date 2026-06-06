<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalinJadwalController extends Controller
{
    public function index(): View
    {
        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view(
            'admin.manajemen-akademik.salin-jadwal',
            [
                'title' => 'Salin Jadwal Semester',
                'subtitle' => 'Salin seluruh jadwal pelajaran dari semester asal ke semester tujuan.',
                'dataSemester' => $dataSemester,
            ]
        );
    }

    public function proses(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'semester_asal_id' => [
                'required',
                'exists:semester,id'
            ],

            'semester_tujuan_id' => [
                'required',
                'exists:semester,id',
                'different:semester_asal_id'
            ],
        ]);

        $jadwalAsal = JadwalPelajaran::where(
            'semester_id',
            $validated['semester_asal_id']
        )->get();

        if ($jadwalAsal->isEmpty()) {
            return back()->with(
                'error',
                'Semester asal belum memiliki jadwal.'
            );
        }

        $jadwalTujuan = JadwalPelajaran::where(
            'semester_id',
            $validated['semester_tujuan_id']
        )->count();

        if ($jadwalTujuan > 0) {
            return back()->with(
                'error',
                'Semester tujuan sudah memiliki jadwal.'
            );
        }

        foreach ($jadwalAsal as $jadwal) {

            JadwalPelajaran::create([
                'semester_id' => $validated['semester_tujuan_id'],
                'kelas_id' => $jadwal->kelas_id,
                'hari_id' => $jadwal->hari_id,
                'jam_pelajaran_id' => $jadwal->jam_pelajaran_id,
                'guru_id' => $jadwal->guru_id,
                'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
                'is_aktif' => true,
            ]);

        }

        return back()->with(
            'success',
            $jadwalAsal->count() .
            ' jadwal berhasil disalin.'
        );
    }
}