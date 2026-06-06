<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\DetailAbsensiPulang;
use App\Models\DetailAbsensiSiswa;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WaliMuridController extends Controller
{
    public function form(): View
    {
        return view('portal.wali-murid.form', [
            'title' => 'Portal Wali Murid',
            'subtitle' => 'Masukkan NIS dan token akses untuk melihat data absensi siswa.',
        ]);
    }

    public function hasil(Request $request): View|RedirectResponse
    {
        $dataValid = $request->validate([
            'nis' => ['required', 'string'],
            'token_akses' => ['required', 'string'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'token_akses.required' => 'Token akses wajib diisi.',
        ]);

        $siswa = Siswa::with('kelas')
            ->where('nis', $dataValid['nis'])
            ->where('token_akses', $dataValid['token_akses'])
            ->where('is_aktif', true)
            ->first();

        if (!$siswa) {
            return back()
                ->withInput()
                ->withErrors([
                    'nis' => 'NIS atau token akses tidak valid.',
                ]);
        }

        $riwayatMasuk = DetailAbsensiSiswa::with([
            'absensiHarian.kelas',
            'absensiHarian.semester.tahunAjaran',
        ])
            ->where('siswa_id', $siswa->id)
            ->whereHas('absensiHarian')
            ->get()
            ->keyBy('absensi_harian_id');

        $riwayatPulang = DetailAbsensiPulang::with('absensiHarian')
            ->where('siswa_id', $siswa->id)
            ->whereHas('absensiHarian')
            ->get()
            ->keyBy('absensi_harian_id');

        $riwayatGabungan = $riwayatMasuk
            ->map(function ($detailMasuk) use ($riwayatPulang) {
                $detailPulang = $riwayatPulang->get($detailMasuk->absensi_harian_id);
                $absensiHarian = $detailMasuk->absensiHarian;

                return (object) [
                    'tanggal_absensi' => $absensiHarian?->tanggal_absensi
                        ? Carbon::parse($absensiHarian->tanggal_absensi)
                        : null,
                    'tahun_ajaran' => $absensiHarian?->semester?->tahunAjaran?->nama_tahun_ajaran,
                    'semester' => $absensiHarian?->semester?->nama_semester,
                    'kelas' => $absensiHarian?->kelas?->nama_kelas,
                    'status_kehadiran' => $detailMasuk->status_kehadiran,
                    'catatan_masuk' => $detailMasuk->catatan,
                    'waktu_masuk' => $absensiHarian?->waktu_masuk,
                    'foto_kelas' => $absensiHarian?->foto_kelas,
                    'status_pulang' => $detailPulang?->status_pulang ?? 'tidak_tercatat',
                    'catatan_pulang' => $detailPulang?->catatan,
                    'jam_pulang_awal' => $detailPulang?->jam_pulang_awal,
                    'waktu_keluar' => $absensiHarian?->waktu_keluar,
                ];
            })
            ->sortByDesc(function ($item) {
                return $item->tanggal_absensi?->format('Y-m-d') ?? '0000-00-00';
            })
            ->values();

        $ringkasanMasuk = [
            'hadir' => $riwayatGabungan->where('status_kehadiran', 'hadir')->count(),
            'sakit' => $riwayatGabungan->where('status_kehadiran', 'sakit')->count(),
            'izin' => $riwayatGabungan->where('status_kehadiran', 'izin')->count(),
            'alpha' => $riwayatGabungan->where('status_kehadiran', 'alpha')->count(),
        ];

        $ringkasanPulang = [
            'pulang' => $riwayatGabungan->where('status_pulang', 'pulang')->count(),
            'pulang_awal' => $riwayatGabungan->where('status_pulang', 'pulang_awal')->count(),
            'tidak_tercatat' => $riwayatGabungan->where('status_pulang', 'tidak_tercatat')->count(),
        ];

        $rekapBulanan = $riwayatGabungan
            ->groupBy(function ($item) {
                return $item->tanggal_absensi
                    ? $item->tanggal_absensi->format('Y-m')
                    : 'tanpa-bulan';
            })
            ->map(function ($items, $bulanKey) {
                $tanggal = $bulanKey !== 'tanpa-bulan'
                    ? Carbon::createFromFormat('Y-m', $bulanKey)
                    : null;

                return (object) [
                    'bulan_key' => $bulanKey,
                    'bulan_label' => $tanggal ? $tanggal->translatedFormat('F Y') : '-',
                    'hadir' => $items->where('status_kehadiran', 'hadir')->count(),
                    'sakit' => $items->where('status_kehadiran', 'sakit')->count(),
                    'izin' => $items->where('status_kehadiran', 'izin')->count(),
                    'alpha' => $items->where('status_kehadiran', 'alpha')->count(),
                    'pulang' => $items->where('status_pulang', 'pulang')->count(),
                    'pulang_awal' => $items->where('status_pulang', 'pulang_awal')->count(),
                    'tidak_tercatat' => $items->where('status_pulang', 'tidak_tercatat')->count(),
                ];
            })
            ->sortBy('bulan_key')
            ->values();

        $rekapJurnalPerMapel = DB::table('detail_jurnal_siswa as djs')
            ->join('jurnal_mengajar as jm', 'djs.jurnal_mengajar_id', '=', 'jm.id')
            ->join('mata_pelajaran as mp', 'jm.mata_pelajaran_id', '=', 'mp.id')
            ->where('djs.siswa_id', $siswa->id)
            ->select(
                'mp.id as mata_pelajaran_id',
                'mp.nama_mata_pelajaran',
                DB::raw("SUM(CASE WHEN djs.status_keikutsertaan = 'bolos' THEN 1 ELSE 0 END) as bolos"),
                DB::raw("SUM(CASE WHEN djs.status_keikutsertaan = 'izin_keluar' THEN 1 ELSE 0 END) as izin_keluar"),
                DB::raw("SUM(CASE WHEN djs.status_keikutsertaan = 'terlambat' THEN 1 ELSE 0 END) as terlambat"),
                DB::raw("SUM(CASE WHEN djs.status_keikutsertaan = 'tidak_masuk_kelas' THEN 1 ELSE 0 END) as tidak_masuk_kelas"),
                DB::raw("COUNT(*) as total_catatan")
            )
            ->groupBy('mp.id', 'mp.nama_mata_pelajaran')
            ->orderByDesc('total_catatan')
            ->get();

        $ringkasanJurnalSiswa = [
            'bolos' => $rekapJurnalPerMapel->sum('bolos'),
            'izin_keluar' => $rekapJurnalPerMapel->sum('izin_keluar'),
            'terlambat' => $rekapJurnalPerMapel->sum('terlambat'),
            'tidak_masuk_kelas' => $rekapJurnalPerMapel->sum('tidak_masuk_kelas'),
            'total_catatan' => $rekapJurnalPerMapel->sum('total_catatan'),
        ];

        $absensiTerakhir = $riwayatGabungan->first();

        $chartMasuk = [
            'labels' => ['Hadir', 'Sakit', 'Izin', 'Alpha'],
            'data' => [
                $ringkasanMasuk['hadir'],
                $ringkasanMasuk['sakit'],
                $ringkasanMasuk['izin'],
                $ringkasanMasuk['alpha'],
            ],
        ];

        $chartPulang = [
            'labels' => ['Pulang', 'Pulang Awal', 'Tidak Tercatat'],
            'data' => [
                $ringkasanPulang['pulang'],
                $ringkasanPulang['pulang_awal'],
                $ringkasanPulang['tidak_tercatat'],
            ],
        ];

        $chartBulanan = [
            'labels' => $rekapBulanan->pluck('bulan_label')->values(),
            'hadir' => $rekapBulanan->pluck('hadir')->values(),
            'sakit' => $rekapBulanan->pluck('sakit')->values(),
            'izin' => $rekapBulanan->pluck('izin')->values(),
            'alpha' => $rekapBulanan->pluck('alpha')->values(),
        ];

        $chartJurnalMapel = [
            'labels' => $rekapJurnalPerMapel->pluck('nama_mata_pelajaran')->values(),
            'data' => $rekapJurnalPerMapel->pluck('total_catatan')->values(),
        ];

        return view('portal.wali-murid.hasil', [
            'title' => 'Hasil Portal Wali Murid',
            'subtitle' => 'Ringkasan, riwayat absensi, dan catatan pembelajaran siswa.',
            'siswa' => $siswa,
            'ringkasanMasuk' => $ringkasanMasuk,
            'ringkasanPulang' => $ringkasanPulang,
            'ringkasanJurnalSiswa' => $ringkasanJurnalSiswa,
            'rekapBulanan' => $rekapBulanan,
            'rekapJurnalPerMapel' => $rekapJurnalPerMapel,
            'riwayatGabungan' => $riwayatGabungan,
            'absensiTerakhir' => $absensiTerakhir,
            'chartMasuk' => $chartMasuk,
            'chartPulang' => $chartPulang,
            'chartBulanan' => $chartBulanan,
            'chartJurnalMapel' => $chartJurnalMapel,
        ]);
    }
}