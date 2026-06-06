<?php

namespace App\Http\Controllers\Admin\PeriodeAkademik;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeriodeAktifController extends Controller
{
    public function index(): View
    {
        $dataTahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')->get();
        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();
        $semesterAktif = Semester::with('tahunAjaran')
            ->where('is_aktif', true)
            ->first();

        return view('admin.periode-akademik.periode-aktif.index', compact(
            'dataTahunAjaran',
            'dataSemester',
            'tahunAjaranAktif',
            'semesterAktif'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'semester_id' => ['required', 'exists:semester,id'],
        ]);

        $semesterTerpilih = Semester::findOrFail($dataValid['semester_id']);

        if ((int) $semesterTerpilih->tahun_ajaran_id !== (int) $dataValid['tahun_ajaran_id']) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'semester_id' => 'Semester yang dipilih tidak sesuai dengan tahun ajaran yang dipilih.',
                ]);
        }

        DB::transaction(function () use ($dataValid) {
            TahunAjaran::query()->update([
                'is_aktif' => false,
            ]);

            Semester::query()->update([
                'is_aktif' => false,
            ]);

            TahunAjaran::where('id', $dataValid['tahun_ajaran_id'])->update([
                'is_aktif' => true,
            ]);

            Semester::where('id', $dataValid['semester_id'])->update([
                'is_aktif' => true,
            ]);
        });

        return redirect()
            ->route('admin.periode-akademik.periode-aktif.index')
            ->with('success', 'Periode akademik aktif berhasil diperbarui.');
    }
}