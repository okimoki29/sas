<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsensiHarian;
use App\Models\DetailAbsensiSiswa;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\JurnalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = Carbon::today()->toDateString();

        $totalTahunAjaran = TahunAjaran::count();
        $totalSemester = Semester::count();
        $totalKelas = Kelas::count();
        $totalGuru = Guru::count();
        $totalMataPelajaran = MataPelajaran::count();
        $totalSiswa = Siswa::count();

        $jumlahKelasSudahAbsensiMasuk = AbsensiHarian::query()
            ->whereDate('tanggal_absensi', $hariIni)
            ->distinct('kelas_id')
            ->count('kelas_id');

        $jumlahKelasBelumAbsensiMasuk = max($totalKelas - $jumlahKelasSudahAbsensiMasuk, 0);

        $jumlahKelasSudahAbsensiKeluar = AbsensiHarian::query()
            ->whereDate('tanggal_absensi', $hariIni)
            ->whereNotNull('guru_keluar_id')
            ->distinct('kelas_id')
            ->count('kelas_id');

        $jumlahKelasBelumAbsensiKeluar = max($totalKelas - $jumlahKelasSudahAbsensiKeluar, 0);

        $jumlahJurnalHariIni = JurnalMengajar::whereDate('tanggal_jurnal', $hariIni)->count();

        $kehadiranHariIni = DetailAbsensiSiswa::query()
            ->join('absensi_harian', 'detail_absensi_siswa.absensi_harian_id', '=', 'absensi_harian.id')
            ->whereDate('absensi_harian.tanggal_absensi', $hariIni)
            ->selectRaw("
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN detail_absensi_siswa.status_kehadiran = 'alpha' THEN 1 ELSE 0 END) as alpha
            ")
            ->first();

        $chartKehadiran = [
            'labels' => ['Hadir', 'Sakit', 'Izin', 'Alpha'],
            'data' => [
                (int) ($kehadiranHariIni->hadir ?? 0),
                (int) ($kehadiranHariIni->sakit ?? 0),
                (int) ($kehadiranHariIni->izin ?? 0),
                (int) ($kehadiranHariIni->alpha ?? 0),
            ],
        ];

        $chartMonitoringKelas = [
            'labels' => [
                'Sudah Absensi Masuk',
                'Belum Absensi Masuk',
                'Sudah Absensi Keluar',
                'Belum Absensi Keluar',
            ],
            'data' => [
                (int) $jumlahKelasSudahAbsensiMasuk,
                (int) $jumlahKelasBelumAbsensiMasuk,
                (int) $jumlahKelasSudahAbsensiKeluar,
                (int) $jumlahKelasBelumAbsensiKeluar,
            ],
        ];

        $jadwalGrid = JadwalPelajaran::query()
            ->join('hari', 'jadwal_pelajaran.hari_id', '=', 'hari.id')
            ->join('jam_pelajaran', 'jadwal_pelajaran.jam_pelajaran_id', '=', 'jam_pelajaran.id')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->leftJoin('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->leftJoin('guru', 'jadwal_pelajaran.guru_id', '=', 'guru.id')
            ->where('jadwal_pelajaran.is_aktif', 1)
            ->select(
                'kelas.id as kelas_id',
                'kelas.nama_kelas',
                'kelas.tingkat',
                'hari.nama_hari',
                'jam_pelajaran.nomor_jam',
                'jam_pelajaran.jam_mulai',
                'jam_pelajaran.jam_selesai',
                'jadwal_pelajaran.jenis_jadwal',
                'jadwal_pelajaran.nama_kegiatan',
                'mata_pelajaran.nama_mata_pelajaran',
                'guru.nama_guru'
            )
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->orderByRaw("
                CASE hari.nama_hari
                    WHEN 'Senin' THEN 1
                    WHEN 'Selasa' THEN 2
                    WHEN 'Rabu' THEN 3
                    WHEN 'Kamis' THEN 4
                    WHEN 'Jumat' THEN 5
                    WHEN 'Sabtu' THEN 6
                    WHEN 'Minggu' THEN 7
                    ELSE 8
                END
            ")
            ->orderBy('jam_pelajaran.nomor_jam')
            ->get()
            ->groupBy(['tingkat', 'nama_kelas']);

        return view('admin.dashboard', [
            'title' => 'Admin SAS',
            'subtitle' => 'Panel administrasi untuk mengelola data, periode, jadwal, dan rekap sistem absensi siswa.',
            'totalTahunAjaran' => $totalTahunAjaran,
            'totalSemester' => $totalSemester,
            'totalKelas' => $totalKelas,
            'totalGuru' => $totalGuru,
            'totalMataPelajaran' => $totalMataPelajaran,
            'totalSiswa' => $totalSiswa,
            'jumlahKelasSudahAbsensiMasuk' => $jumlahKelasSudahAbsensiMasuk,
            'jumlahKelasBelumAbsensiMasuk' => $jumlahKelasBelumAbsensiMasuk,
            'jumlahKelasSudahAbsensiKeluar' => $jumlahKelasSudahAbsensiKeluar,
            'jumlahKelasBelumAbsensiKeluar' => $jumlahKelasBelumAbsensiKeluar,
            'jumlahJurnalHariIni' => $jumlahJurnalHariIni,
            'chartKehadiran' => $chartKehadiran,
            'chartMonitoringKelas' => $chartMonitoringKelas,
            'hariIniLabel' => Carbon::parse($hariIni)->translatedFormat('d F Y'),
            'jadwalGrid' => $jadwalGrid,
        ]);
    }
}