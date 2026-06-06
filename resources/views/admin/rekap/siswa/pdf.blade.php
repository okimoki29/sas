<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Per Siswa</title>

    <style>
        @page {
            margin: 16mm 12mm 18mm 12mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #111827;
            margin: 0;
            position: relative;
        }

        .watermark {
            position: fixed;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 56px;
            color: rgba(120, 120, 120, 0.08);
            font-weight: bold;
            z-index: -1;
            white-space: nowrap;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
        }

        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #6b7280;
        }

        .info-table,
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px 6px;
            border: 1px solid #cfcfcf;
            font-size: 9px;
        }

        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
            background: #f3f4f6;
        }

        .section-title {
            margin-top: 12px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .table {
            table-layout: fixed;
        }

        .table th,
        .table td {
            border: 1px solid #cfcfcf;
            padding: 4px 5px;
            font-size: 8px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .table th {
            background: #f3f4f6;
            text-align: left;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px;
        }

        .summary-table td {
            border: 1px solid #cfcfcf;
            width: 25%;
            padding: 6px 5px;
            text-align: center;
        }

        .summary-title {
            font-size: 8px;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 13px;
            font-weight: bold;
        }

        .signature-section {
            width: 100%;
            margin-top: 18px;
        }

        .signature-box {
            width: 240px;
            margin-left: auto;
            text-align: center;
            font-size: 10px;
        }

        .signature-space {
            height: 60px;
        }

        .footer-note {
            margin-top: 6px;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    @php
        $jumlahRiwayat = $riwayatAbsensi->count();

        if ($jumlahRiwayat <= 5) {
            $tinggiRuangTandaTangan = 120;
        } elseif ($jumlahRiwayat <= 12) {
            $tinggiRuangTandaTangan = 80;
        } elseif ($jumlahRiwayat <= 20) {
            $tinggiRuangTandaTangan = 45;
        } else {
            $tinggiRuangTandaTangan = 20;
        }
    @endphp

    <div class="watermark">SMK TARUNA BAKTI BATURRADEN</div>

    <div class="header">
        <h1>Rekap Absensi Per Siswa</h1>
        <p>Sistem Absensi Siswa (SAS) - SMK Taruna Bakti Baturraden</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Tahun Ajaran</td>
            <td>{{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
        </tr>
        <tr>
            <td>Semester</td>
            <td>{{ $semester->nama_semester }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>{{ $kelas?->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td>{{ $siswa->nama_siswa }}</td>
        </tr>
        <tr>
            <td>NIS</td>
            <td>{{ $siswa->nis }}</td>
        </tr>
        <tr>
            <td>Periode Semester</td>
            <td>{{ $semester->tanggal_mulai }} s.d. {{ $semester->tanggal_selesai }}</td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Kehadiran</div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-title">Total Hadir</div>
                <div class="summary-value">{{ $ringkasanMasuk['hadir'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Sakit</div>
                <div class="summary-value">{{ $ringkasanMasuk['sakit'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Izin</div>
                <div class="summary-value">{{ $ringkasanMasuk['izin'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Alpha</div>
                <div class="summary-value">{{ $ringkasanMasuk['alpha'] ?? 0 }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="summary-title">Total Pulang</div>
                <div class="summary-value">{{ $ringkasanKeluar['pulang'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Pulang Awal</div>
                <div class="summary-value">{{ $ringkasanKeluar['pulang_awal'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Tidak Tercatat</div>
                <div class="summary-value">{{ $ringkasanKeluar['tidak_tercatat'] ?? 0 }}</div>
            </td>
            <td>
                <div class="summary-title">Total Hari Absensi</div>
                <div class="summary-value">{{ $riwayatAbsensi->count() }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rekap Per Bulan</div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 18%;">Bulan</th>
                <th style="width: 10%;">Total Hadir</th>
                <th style="width: 10%;">Total Sakit</th>
                <th style="width: 10%;">Total Izin</th>
                <th style="width: 10%;">Total Alpha</th>
                <th style="width: 10%;">Total Pulang</th>
                <th style="width: 16%;">Total Pulang Awal</th>
                <th style="width: 16%;">Total Tidak Tercatat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapBulanan as $item)
                <tr>
                    <td>{{ $item->bulan_label }}</td>
                    <td>{{ $item->hadir }}</td>
                    <td>{{ $item->sakit }}</td>
                    <td>{{ $item->izin }}</td>
                    <td>{{ $item->alpha }}</td>
                    <td>{{ $item->pulang }}</td>
                    <td>{{ $item->pulang_awal }}</td>
                    <td>{{ $item->tidak_tercatat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data rekap bulanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Riwayat Absensi Siswa</div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 10%;">Status Masuk</th>
                <th style="width: 10%;">Status Pulang</th>
                <th style="width: 9%;">Waktu Masuk</th>
                <th style="width: 9%;">Waktu Keluar</th>
                <th style="width: 11%;">Jam Pulang Awal</th>
                <th style="width: 18%;">Catatan Masuk</th>
                <th style="width: 19%;">Catatan Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatAbsensi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_absensi }}</td>
                    <td>{{ $item->status_kehadiran }}</td>
                    <td>{{ $item->status_pulang ?? '-' }}</td>
                    <td>{{ $item->waktu_masuk ?? '-' }}</td>
                    <td>{{ $item->waktu_keluar ?? '-' }}</td>
                    <td>{{ $item->jam_pulang_awal ?? '-' }}</td>
                    <td>{{ $item->catatan ?: '-' }}</td>
                    <td>{{ $item->catatan_pulang ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada riwayat absensi siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature-section" style="margin-top: {{ $tinggiRuangTandaTangan }}px;">
        <div class="signature-box">
            <div>Wali Kelas {{ $kelas?->nama_kelas ?? '-' }}</div>
            <div class="signature-space"></div>
            <div><strong>(........................................)</strong></div>
        </div>
    </div>

    <div class="footer-note">
        Dicetak dari Sistem Absensi Siswa (SAS)
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script('
                $font = $fontMetrics->get_font("Arial", "normal");
                $size = 9;
                $pageText = "Halaman " . $PAGE_NUM . " dari " . $PAGE_COUNT;
                $x = 690;
                $y = 575;
                $pdf->text($x, $y, $pageText, $font, $size);
            ');
        }
    </script>
</body>
</html>