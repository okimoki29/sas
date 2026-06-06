<?php

namespace App\Http\Controllers\Admin\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\DetailJurnalSiswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringJurnalSiswaController extends Controller
{
    public function index(Request $request): View
    {
        $kelasId = $request->query('kelas_id');
        $guruId = $request->query('guru_id');
        $siswaId = $request->query('siswa_id');
        $statusKeikutsertaan = $request->query('status_keikutsertaan');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $dataGuru = Guru::where('is_aktif', true)
            ->orderBy('nama_guru')
            ->get();

        $dataSiswa = Siswa::where('is_aktif', true)
            ->orderBy('nama_siswa')
            ->get();

        $opsiStatus = [
            'bolos' => 'Bolos',
            'izin_keluar' => 'Izin Keluar',
            'terlambat' => 'Terlambat',
            'tidak_masuk_kelas' => 'Tidak Masuk Kelas',
        ];

        $query = DetailJurnalSiswa::with([
            'siswa.kelas',
            'jurnalMengajar.guru',
            'jurnalMengajar.kelas',
            'jurnalMengajar.mataPelajaran',
            'jurnalMengajar.jadwalPelajaran.hari',
            'jurnalMengajar.jadwalPelajaran.jamPelajaran',
        ])
            ->join('jurnal_mengajar', 'detail_jurnal_siswa.jurnal_mengajar_id', '=', 'jurnal_mengajar.id')
            ->select('detail_jurnal_siswa.*')
            ->orderByDesc('jurnal_mengajar.tanggal_jurnal')
            ->orderByDesc('detail_jurnal_siswa.id');

        if (!empty($kelasId)) {
            $query->where('jurnal_mengajar.kelas_id', $kelasId);
        }

        if (!empty($guruId)) {
            $query->where('jurnal_mengajar.guru_id', $guruId);
        }

        if (!empty($siswaId)) {
            $query->where('detail_jurnal_siswa.siswa_id', $siswaId);
        }

        if (!empty($statusKeikutsertaan)) {
            $query->where('detail_jurnal_siswa.status_keikutsertaan', $statusKeikutsertaan);
        }

        if (!empty($tanggalMulai)) {
            $query->whereDate('jurnal_mengajar.tanggal_jurnal', '>=', $tanggalMulai);
        }

        if (!empty($tanggalSelesai)) {
            $query->whereDate('jurnal_mengajar.tanggal_jurnal', '<=', $tanggalSelesai);
        }

        $totalKasus = (clone $query)->count();

        $jumlahBolos = (clone $query)
            ->where('detail_jurnal_siswa.status_keikutsertaan', 'bolos')
            ->count();

        $jumlahIzinKeluar = (clone $query)
            ->where('detail_jurnal_siswa.status_keikutsertaan', 'izin_keluar')
            ->count();

        $jumlahTerlambat = (clone $query)
            ->where('detail_jurnal_siswa.status_keikutsertaan', 'terlambat')
            ->count();

        $jumlahTidakMasukKelas = (clone $query)
            ->where('detail_jurnal_siswa.status_keikutsertaan', 'tidak_masuk_kelas')
            ->count();

        $dataMonitoring = $query->paginate(20)->withQueryString();

        return view('admin.monitoring.jurnal-siswa.index', compact(
            'dataKelas',
            'dataGuru',
            'dataSiswa',
            'opsiStatus',
            'kelasId',
            'guruId',
            'siswaId',
            'statusKeikutsertaan',
            'tanggalMulai',
            'tanggalSelesai',
            'totalKasus',
            'jumlahBolos',
            'jumlahIzinKeluar',
            'jumlahTerlambat',
            'jumlahTidakMasukKelas',
            'dataMonitoring'
        ));
    }
}