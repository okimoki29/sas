<?php

namespace App\Http\Controllers\Admin\Rekap;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JurnalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class RekapJurnalController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $kelasId = $request->query('kelas_id');
        $guruId = $request->query('guru_id');
        $mataPelajaranId = $request->query('mata_pelajaran_id');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        $dataSemester = Semester::with('tahunAjaran')
            ->orderByDesc('tanggal_mulai')
            ->get();

        $dataKelas = Kelas::where('is_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        $dataGuru = Guru::where('is_aktif', true)
            ->orderBy('nama_guru')
            ->get();

        $dataMataPelajaran = MataPelajaran::where('is_aktif', true)
            ->orderBy('nama_mata_pelajaran')
            ->get();

        $query = JurnalMengajar::with([
            'semester.tahunAjaran',
            'kelas',
            'guru',
            'mataPelajaran',
            'jadwalPelajaran.jamPelajaran', // ✅ FIX
        ])
        ->orderByDesc('tanggal_jurnal')
        ->orderBy('kelas_id')
        ->orderBy('guru_id')
        ->orderBy('mata_pelajaran_id');

        if (!empty($semesterId)) {
            $query->where('semester_id', $semesterId);
        }

        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }

        if (!empty($guruId)) {
            $query->where('guru_id', $guruId);
        }

        if (!empty($mataPelajaranId)) {
            $query->where('mata_pelajaran_id', $mataPelajaranId);
        }

        if (!empty($tanggalMulai)) {
            $query->whereDate('tanggal_jurnal', '>=', $tanggalMulai);
        }

        if (!empty($tanggalSelesai)) {
            $query->whereDate('tanggal_jurnal', '<=', $tanggalSelesai);
        }

        $dataMentah = $query->get();

        $dataRekapJurnal = $dataMentah
            ->groupBy(function ($item) {
                return implode('|', [
                    $item->tanggal_jurnal instanceof \Carbon\Carbon
                        ? $item->tanggal_jurnal->format('Y-m-d')
                        : $item->tanggal_jurnal,
                    $item->semester_id,
                    $item->kelas_id,
                    $item->guru_id,
                    $item->mata_pelajaran_id,
                ]);
            })
            ->map(function (Collection $items) {

                // ✅ FIX ambil nomor jam dari jadwalPelajaran
                $items = $items->sortBy(function ($item) {
                    return optional(optional($item->jadwalPelajaran)->jamPelajaran)->nomor_jam ?? 999;
                })->values();

                $first = $items->first();

                $nomorJam = $items
                    ->map(function ($item) {
                        return optional(optional($item->jadwalPelajaran)->jamPelajaran)->nomor_jam;
                    })
                    ->filter()
                    ->map(fn ($jam) => (int) $jam)
                    ->sort()
                    ->values();

                $jamMulai = $nomorJam->first();
                $jamSelesai = $nomorJam->last();

                $rentangJam = '-';

                if ($jamMulai && $jamSelesai) {
                    $rentangJam = $jamMulai === $jamSelesai
                        ? 'Jam ke-' . $jamMulai
                        : 'Jam ke-' . $jamMulai . ' s.d. Jam ke-' . $jamSelesai;
                }

                $materiGabungan = $items
                    ->pluck('materi')
                    ->filter()
                    ->map(fn ($materi) => trim($materi))
                    ->unique()
                    ->values();

                $ringkasanMateri = $materiGabungan->implode('; ');

                if (mb_strlen($ringkasanMateri) > 140) {
                    $ringkasanMateri = mb_substr($ringkasanMateri, 0, 140) . '...';
                }

                return (object) [
                    'tanggal_jurnal' => $first->tanggal_jurnal instanceof \Carbon\Carbon
                        ? $first->tanggal_jurnal->format('Y-m-d')
                        : $first->tanggal_jurnal,
                    'semester' => $first->semester,
                    'kelas' => $first->kelas,
                    'guru' => $first->guru,
                    'mataPelajaran' => $first->mataPelajaran,
                    'jumlah_jam' => $items->count(),
                    'rentang_jam' => $rentangJam,
                    'ringkasan_materi' => $ringkasanMateri ?: '-',
                    'jurnal_ids' => $items->pluck('id')->values(),
                    'first_jurnal_id' => $first->id,
                ];
            })
            ->sortByDesc('tanggal_jurnal')
            ->values();

        return view('admin.rekap.jurnal.index', compact(
            'dataSemester',
            'dataKelas',
            'dataGuru',
            'dataMataPelajaran',
            'semesterId',
            'kelasId',
            'guruId',
            'mataPelajaranId',
            'tanggalMulai',
            'tanggalSelesai',
            'dataRekapJurnal'
        ));
    }

    public function show(JurnalMengajar $jurnalMengajar): View
    {
        $jurnalMengajar->load([
            'semester.tahunAjaran',
            'kelas',
            'guru',
            'mataPelajaran',
            'jadwalPelajaran.jamPelajaran', // ✅ FIX
        ]);

        $dataDetailJurnal = JurnalMengajar::with([
            'semester.tahunAjaran',
            'kelas',
            'guru',
            'mataPelajaran',
            'jadwalPelajaran.jamPelajaran', // ✅ FIX
        ])
            ->whereDate('tanggal_jurnal', $jurnalMengajar->tanggal_jurnal)
            ->where('semester_id', $jurnalMengajar->semester_id)
            ->where('kelas_id', $jurnalMengajar->kelas_id)
            ->where('guru_id', $jurnalMengajar->guru_id)
            ->where('mata_pelajaran_id', $jurnalMengajar->mata_pelajaran_id)
            ->get()
            ->sortBy(function ($item) {
                return optional(optional($item->jadwalPelajaran)->jamPelajaran)->nomor_jam ?? 999;
            })
            ->values();

        return view('admin.rekap.jurnal.show', compact(
            'jurnalMengajar',
            'dataDetailJurnal'
        ));
    }
}