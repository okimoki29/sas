<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Semester</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        .kop-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .logo {
            width: 90px;
            text-align: center;
        }

        .logo img {
            width: 80px;
            height: auto;
        }

        .kop-text {
            flex: 1;
            text-align: center;
        }

        .kop-text h1 {
            margin: 0;
            font-size: 22px;
        }

        .kop-text p {
            margin: 3px 0;
            font-size: 11px;
            line-height: 1.4;
        }

        .garis-kop {
            border: 0;
            border-top: 2px solid #000;
            margin: 10px 0 20px;
        }

        h3 {
            margin: 0 0 18px;
            text-align: center;
            text-decoration: underline;
        }

        .info {
            margin-bottom: 16px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 3px 0;
        }

        .ringkasan {
            margin-bottom: 18px;
            line-height: 1.6;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #111827;
            padding: 6px;
            vertical-align: top;
        }

        table.data th {
            background: #f3f4f6;
            text-align: center;
        }

        .ttd {
            margin-top: 55px;
            width: 100%;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .nama-ttd {
            margin-top: 70px;
            display: inline-block;
            min-width: 220px;
            border-bottom: 1px solid #111827;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="no-print" style="margin-bottom: 16px;">
    <button onclick="window.print()">Cetak</button>
</div>

<div class="kop-wrapper">
    <div class="logo">
        <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK">
    </div>

    <div class="kop-text">
        <h1>SMK TARUNA BAKTI BATURRADEN</h1>
        <p>Jl. Sidaluhur, Dusun I, Rempoah, Kec. Baturaden, Kabupaten Banyumas, Jawa Tengah</p>
        <p>Telp. (0281) 6871192</p>
        <p>https://smktarunabaktibaturraden.sch.id</p>
    </div>
</div>

<hr class="garis-kop">

<h3>REKAP ABSENSI SEMESTER</h3>

<div class="info">
    <table>
        <tr>
            <td width="160">Semester</td>
            <td>: {{ $semester->nama_semester }}</td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>: {{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: {{ $kelas?->nama_kelas ?? 'Semua Kelas' }}</td>
        </tr>
        <tr>
            <td>Tanggal Cetak</td>
            <td>: {{ now()->translatedFormat('d F Y H:i') }}</td>
        </tr>
    </table>
</div>

<div class="ringkasan">
    <strong>Ringkasan:</strong><br>
    Total Data Absensi : {{ $dataAbsensi->count() }} data
</div>

<table class="data">
    <thead>
        <tr>
            <th width="35">No</th>
            <th>Tanggal</th>
            <th>Kelas</th>
            <th>Guru Masuk</th>
            <th>Guru Keluar</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alfa</th>
        </tr>
    </thead>

    <tbody>
        @forelse($dataAbsensi as $absensi)
            @php
                $detail = $absensi->detailAbsensiSiswa;

                $hadir = $detail->where('status_kehadiran', 'hadir')->count();
                $izin = $detail->where('status_kehadiran', 'izin')->count();
                $sakit = $detail->where('status_kehadiran', 'sakit')->count();

                $alfa = $detail->where('status_kehadiran', 'alpha')->count()
                    + $detail->where('status_kehadiran', 'alfa')->count();

                $tanggalAbsensi = $absensi->tanggal_absensi instanceof \Carbon\Carbon
                    ? $absensi->tanggal_absensi->translatedFormat('d F Y')
                    : $absensi->tanggal_absensi;
            @endphp

            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $tanggalAbsensi }}</td>
                <td>{{ $absensi->kelas?->nama_kelas ?? '-' }}</td>
                <td>{{ $absensi->guruMasuk?->nama_guru ?? '-' }}</td>
                <td>{{ $absensi->guruKeluar?->nama_guru ?? '-' }}</td>
                <td align="center">{{ $hadir }}</td>
                <td align="center">{{ $izin }}</td>
                <td align="center">{{ $sakit }}</td>
                <td align="center">{{ $alfa }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" align="center">
                    Belum ada data absensi pada semester ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="ttd">
    <tr>
        <td>
            Mengetahui,<br>
            Wakil Kepala Sekolah Bidang Kurikulum
            <br>
            <span class="nama-ttd">&nbsp;</span>
        </td>

        <td>
            Baturraden, {{ now()->translatedFormat('d F Y') }}<br>
            Kepala Sekolah
            <br>
            <span class="nama-ttd">&nbsp;</span>
        </td>
    </tr>
</table>

<script>
    window.onload = function () {
        window.print();
    };
</script>

</body>
</html>