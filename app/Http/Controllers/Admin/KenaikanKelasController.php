<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KenaikanKelasController extends Controller
{
    public function index(): View
    {
        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.manajemen-akademik.kenaikan-kelas', [
            'title' => 'Kenaikan Kelas',
            'subtitle' => 'Pindahkan siswa aktif dari kelas asal ke kelas tujuan saat pergantian tahun ajaran.',
            'dataKelas' => $dataKelas,
        ]);
    }

    public function proses(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_asal_id' => ['required', 'exists:kelas,id'],
            'kelas_tujuan_id' => ['required', 'exists:kelas,id', 'different:kelas_asal_id'],
        ], [
            'kelas_asal_id.required' => 'Kelas asal wajib dipilih.',
            'kelas_asal_id.exists' => 'Kelas asal tidak valid.',
            'kelas_tujuan_id.required' => 'Kelas tujuan wajib dipilih.',
            'kelas_tujuan_id.exists' => 'Kelas tujuan tidak valid.',
            'kelas_tujuan_id.different' => 'Kelas tujuan tidak boleh sama dengan kelas asal.',
        ]);

        $kelasAsal = Kelas::findOrFail($dataValid['kelas_asal_id']);
        $kelasTujuan = Kelas::findOrFail($dataValid['kelas_tujuan_id']);

        $jumlahSiswaAsal = Siswa::where('kelas_id', $kelasAsal->id)
            ->where('is_aktif', true)
            ->count();

        if ($jumlahSiswaAsal === 0) {
            return back()->with('error', 'Tidak ada siswa aktif pada kelas asal yang dipilih.');
        }

        $jumlahSiswaTujuan = Siswa::where('kelas_id', $kelasTujuan->id)
            ->where('is_aktif', true)
            ->count();

        if ($jumlahSiswaTujuan > 0) {
            return back()->with(
                'error',
                'Kelas tujuan masih berisi ' . $jumlahSiswaTujuan . ' siswa aktif. Pindahkan atau kosongkan kelas tujuan terlebih dahulu agar data tidak menumpuk.'
            );
        }

        Siswa::where('kelas_id', $kelasAsal->id)
            ->where('is_aktif', true)
            ->update([
                'kelas_id' => $kelasTujuan->id,
            ]);

        return back()->with(
            'success',
            $jumlahSiswaAsal . ' siswa dari ' . $kelasAsal->nama_kelas . ' berhasil dipindahkan ke ' . $kelasTujuan->nama_kelas . '.'
        );
    }
}