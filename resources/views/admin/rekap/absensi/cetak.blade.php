<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Rekap Absensi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            margin: 24px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: #4b5563;
        }

        .info-box {
            margin-bottom: 20px;
        }

        .info-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-box td {
            padding: 6px 8px;
            vertical-align: top;
        }

        .info-box td:first-child {
            width: 180px;
            font-weight: bold;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .table th,
        .table td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }

        .table th {
            background: #f3f4f6;
        }

        .footer {
            margin-top: 24px;
            font-size: 12px;
            color: #4b5563;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 18px;">
        <button onclick="window.print()" style="padding: 8px 14px; border: none; background: #2563eb; color: white; border-radius: 6px; cursor: pointer;">
            Cetak Sekarang
        </button>
    </div>

    <div class="header">
        <h1>Rekap Absensi Siswa</h1>
        <p>Sistem Absensi Siswa (SAS) - SMK Taruna Bakti Baturraden</p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td>Semester</td>
                <td>: {{ $semester ? (($semester->tahunAjaran?->nama_tahun_ajaran ?? '-') . ' - ' . $semester->nama_semester) : 'Semua Semester' }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: {{ $kelas?->nama_kelas ?? 'Semua Kelas' }}</td>
            </tr>
            <tr>
                <td>Bulan Rekap</td>
                <td>: {{ $bulan ? \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') : 'Semua Bulan' }}</td>
            </tr>
            <tr>
                <td>Total Data</td>
                <td>: {{ $dataRekapAbsensi->count() }} rekap absensi</td>
            </tr>
        </table>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th width="40">No</th>
            <th>Tanggal</th>
            <th>Semester</th>
            <th>Kelas</th>
            <th>Guru Masuk</th>
            <th>Guru Keluar</th>
            <th>Jumlah Siswa</th>
            <th>Status Keluar</th>
        </tr>
        </thead>
        <tbody>
        @forelse($dataRekapAbsensi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal_absensi }}</td>
                <td>{{ $item->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }} - {{ $item->semester?->nama_semester ?? '-' }}</td>
                <td>{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                <td>{{ $item->guruMasuk?->nama_guru ?? '-' }}</td>
                <td>{{ $item->guruKeluar?->nama_guru ?? '-' }}</td>
                <td>{{ $item->detail_absensi_siswa_count }}</td>
                <td>{{ $item->guru_keluar_id ? 'Sudah Keluar' : 'Belum Keluar' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Tidak ada data rekap absensi untuk filter yang dipilih.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
    </div>
</body>
</html>