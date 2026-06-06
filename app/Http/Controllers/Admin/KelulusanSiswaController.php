<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelulusanSiswaController extends Controller
{
    public function index(): View
    {
        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.manajemen-akademik.kelulusan-siswa', [
            'title' => 'Kelulusan Siswa',
            'subtitle' => 'Nonaktifkan siswa kelas akhir yang sudah lulus tanpa menghapus riwayat data.',
            'dataKelas' => $dataKelas,
        ]);
    }

    public function proses(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak valid.',
        ]);

        $jumlahSiswa = Siswa::where('kelas_id', $dataValid['kelas_id'])
            ->where('is_aktif', true)
            ->count();

        if ($jumlahSiswa === 0) {
            return back()->with('error', 'Tidak ada siswa aktif pada kelas yang dipilih.');
        }

        Siswa::where('kelas_id', $dataValid['kelas_id'])
            ->where('is_aktif', true)
            ->update([
                'is_aktif' => false,
            ]);

        return back()->with('success', $jumlahSiswa . ' siswa berhasil dinonaktifkan sebagai alumni/lulus.');
    }
}