@extends('layouts.admin')

@section('content')
    <div class="grid">
        <div class="stat-card">
            <h3>Total Tahun Ajaran</h3>
            <p>{{ $totalTahunAjaran }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Semester</h3>
            <p>{{ $totalSemester }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Kelas</h3>
            <p>{{ $totalKelas }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Guru</h3>
            <p>{{ $totalGuru }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Mata Pelajaran</h3>
            <p>{{ $totalMataPelajaran }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Siswa</h3>
            <p>{{ $totalSiswa }}</p>
        </div>
    </div>

    <div class="card">
        <h2>Ringkasan Sistem</h2>
        <p class="section-note">
            Sampai tahap ini sistem sudah memiliki modul master data, periode aktif, jadwal pelajaran,
            absensi masuk, absensi keluar, jurnal mengajar, rekap admin, dan portal wali murid.
        </p>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 style="margin-bottom:6px;">Monitoring Hari Ini</h2>
                <p class="section-note" style="margin:0;">
                    Ringkasan operasional sekolah pada {{ $hariIniLabel }}.
                </p>
            </div>

            <span class="badge badge-warning">{{ $hariIniLabel }}</span>
        </div>

        <div class="grid" style="margin-top:18px;">
            <div class="stat-card">
                <h3>Kelas Sudah Absensi Masuk</h3>
                <p>{{ $jumlahKelasSudahAbsensiMasuk }}</p>
            </div>

            <div class="stat-card">
                <h3>Kelas Belum Absensi Masuk</h3>
                <p>{{ $jumlahKelasBelumAbsensiMasuk }}</p>
            </div>

            <div class="stat-card">
                <h3>Kelas Sudah Absensi Keluar</h3>
                <p>{{ $jumlahKelasSudahAbsensiKeluar }}</p>
            </div>

            <div class="stat-card">
                <h3>Kelas Belum Absensi Keluar</h3>
                <p>{{ $jumlahKelasBelumAbsensiKeluar }}</p>
            </div>

            <div class="stat-card">
                <h3>Jurnal Mengajar Hari Ini</h3>
                <p>{{ $jumlahJurnalHariIni }}</p>
            </div>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <h2>Chart Kehadiran Hari Ini</h2>
            <p class="section-note">
                Distribusi status kehadiran siswa berdasarkan absensi masuk hari ini.
            </p>
            <div style="height: 320px; margin-top: 16px;">
                <canvas id="chartKehadiran"></canvas>
            </div>
        </div>

        <div class="card">
            <h2>Chart Monitoring Kelas</h2>
            <p class="section-note">
                Ringkasan status absensi masuk dan absensi keluar per kelas untuk hari ini.
            </p>
            <div style="height: 320px; margin-top: 16px;">
                <canvas id="chartMonitoringKelas"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 style="margin-bottom:6px;">Jadwal Pelajaran Aktif Format Grid</h2>
                <p class="section-note" style="margin:0;">
                    Tampilan jadwal aktif per kelas dengan isi sel berupa nama mata pelajaran dan nama guru agar admin lebih mudah memantau susunan jadwal.
                </p>
            </div>

            <button type="button" id="toggleJadwalBtn" class="btn btn-primary">
                Tampilkan Jadwal
            </button>
        </div>

        <style>
            .jadwal-wrapper-hidden {
                display: none;
            }

            .jadwal-kelas-card {
                margin-top: 22px;
                border: 1px solid #e5e7eb;
                border-radius: 18px;
                overflow: hidden;
                background: #ffffff;
                box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            }

            .jadwal-kelas-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 16px 18px;
                background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 45%, #f5d0fe 100%);
                border-bottom: 1px solid #e5e7eb;
                flex-wrap: wrap;
            }

            .jadwal-kelas-title {
                margin: 0;
                font-size: 18px;
                font-weight: bold;
                color: #1e293b;
            }

            .jadwal-kelas-subtitle {
                margin: 4px 0 0 0;
                font-size: 13px;
                color: #475569;
            }

            .jadwal-grid-table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                min-width: 1100px;
            }

            .jadwal-grid-table th {
                background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
                color: #ffffff;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                padding: 14px 12px;
                text-align: center;
                border-right: 1px solid rgba(255,255,255,0.12);
            }

            .jadwal-grid-table th:first-child,
            .jadwal-grid-table th:nth-child(2) {
                position: sticky;
                left: 0;
                z-index: 3;
            }

            .jadwal-grid-table th:nth-child(2) {
                left: 70px;
                z-index: 3;
            }

            .jadwal-grid-table td {
                border-bottom: 1px solid #e5e7eb;
                border-right: 1px solid #f1f5f9;
                padding: 10px 10px;
                vertical-align: top;
                background: #ffffff;
            }

            .jadwal-grid-table tbody tr:nth-child(even) td {
                background: #fcfcfd;
            }

            .jadwal-grid-table td:first-child,
            .jadwal-grid-table td:nth-child(2) {
                position: sticky;
                left: 0;
                z-index: 2;
                background: #f8fafc;
                text-align: center;
                font-weight: bold;
            }

            .jadwal-grid-table td:nth-child(2) {
                left: 70px;
                font-weight: normal;
                color: #374151;
            }

            .jadwal-grid-table tbody tr:nth-child(even) td:first-child,
            .jadwal-grid-table tbody tr:nth-child(even) td:nth-child(2) {
                background: #f1f5f9;
            }

            .cell-pelajaran {
                line-height: 1.4;
            }

            .cell-mapel {
                display: block;
                font-weight: bold;
                color: #111827;
                margin-bottom: 3px;
            }

            .cell-guru {
                display: block;
                font-size: 12px;
                color: #6b7280;
            }

            .cell-kegiatan {
                display: inline-block;
                padding: 6px 10px;
                border-radius: 999px;
                background: #fef3c7;
                color: #92400e;
                font-size: 12px;
                font-weight: bold;
                line-height: 1.3;
            }

            .cell-kosong {
                color: #9ca3af;
                font-style: italic;
                text-align: center;
                display: block;
            }

            .nomor-jam-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                border-radius: 999px;
                background: #dbeafe;
                color: #1d4ed8;
                font-weight: bold;
            }

            .jam-label {
                font-size: 13px;
                white-space: nowrap;
            }

            @media (max-width: 991px) {
                .jadwal-grid-table th:first-child,
                .jadwal-grid-table th:nth-child(2),
                .jadwal-grid-table td:first-child,
                .jadwal-grid-table td:nth-child(2) {
                    position: static;
                }
            }
        </style>

        <div id="jadwalPelajaranWrapper" class="jadwal-wrapper-hidden">
            @forelse($jadwalGrid as $tingkat => $kelasGroup)
                @foreach($kelasGroup as $namaKelas => $jadwalKelas)
                    <div class="jadwal-kelas-card">
                        <div class="jadwal-kelas-header">
                            <div>
                                <h3 class="jadwal-kelas-title">Kelas {{ $namaKelas }}</h3>
                                <p class="jadwal-kelas-subtitle">Monitoring jadwal aktif untuk tingkat {{ $tingkat }}</p>
                            </div>

                            <span class="badge badge-success">Tingkat {{ $tingkat }}</span>
                        </div>

                        <div class="table-wrapper">
                            <table class="jadwal-grid-table">
                                <thead>
                                <tr>
                                    <th width="70">No</th>
                                    <th width="140">Jam</th>
                                    <th>Senin</th>
                                    <th>Selasa</th>
                                    <th>Rabu</th>
                                    <th>Kamis</th>
                                    <th>Jumat</th>
                                </tr>
                                </thead>
                                <tbody>
                                @for($i = 1; $i <= 11; $i++)
                                    @php
                                        $rowJam = $jadwalKelas->firstWhere('nomor_jam', $i);
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="nomor-jam-badge">{{ $i }}</span>
                                        </td>
                                        <td>
                                            @if($rowJam)
                                                <span class="jam-label">
                                                    {{ \Carbon\Carbon::parse($rowJam->jam_mulai)->format('H:i') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($rowJam->jam_selesai)->format('H:i') }}
                                                </span>
                                            @else
                                                <span class="cell-kosong">-</span>
                                            @endif
                                        </td>

                                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                                            @php
                                                $data = $jadwalKelas
                                                    ->where('nomor_jam', $i)
                                                    ->where('nama_hari', $hari)
                                                    ->first();
                                            @endphp

                                            <td>
                                                @if($data)
                                                    @if($data->jenis_jadwal === 'non_pelajaran')
                                                        <span class="cell-kegiatan">{{ $data->nama_kegiatan ?: '-' }}</span>
                                                    @else
                                                        <div class="cell-pelajaran">
                                                            <span class="cell-mapel">{{ $data->nama_mata_pelajaran }}</span>
                                                            <span class="cell-guru">{{ $data->nama_guru }}</span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="cell-kosong">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @empty
                <div class="alert-error" style="margin-top: 16px;">
                    Belum ada data jadwal pelajaran aktif.
                </div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <h2>Akses Cepat Admin</h2>
        <div class="form-actions">
            <a href="{{ route('admin.master-data.siswa.index') }}" class="btn btn-primary">Kelola Siswa</a>
            <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}" class="btn btn-success">Kelola Jadwal</a>
            <a href="{{ route('admin.rekap.absensi.index') }}" class="btn btn-secondary">Lihat Rekap Absensi</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartKehadiranCtx = document.getElementById('chartKehadiran');
        if (chartKehadiranCtx) {
            new Chart(chartKehadiranCtx, {
                type: 'bar',
                data: {
                    labels: @json($chartKehadiran['labels']),
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: @json($chartKehadiran['data']),
                        borderWidth: 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        const chartMonitoringKelasCtx = document.getElementById('chartMonitoringKelas');
        if (chartMonitoringKelasCtx) {
            new Chart(chartMonitoringKelasCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($chartMonitoringKelas['labels']),
                    datasets: [{
                        label: 'Jumlah Kelas',
                        data: @json($chartMonitoringKelas['data']),
                        borderWidth: 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true
                }
            });
        }

        const toggleJadwalBtn = document.getElementById('toggleJadwalBtn');
        const jadwalPelajaranWrapper = document.getElementById('jadwalPelajaranWrapper');

        if (toggleJadwalBtn && jadwalPelajaranWrapper) {
            toggleJadwalBtn.addEventListener('click', function () {
                const isHidden = jadwalPelajaranWrapper.classList.contains('jadwal-wrapper-hidden');

                if (isHidden) {
                    jadwalPelajaranWrapper.classList.remove('jadwal-wrapper-hidden');
                    toggleJadwalBtn.textContent = 'Tutup Jadwal';
                    toggleJadwalBtn.classList.remove('btn-primary');
                    toggleJadwalBtn.classList.add('btn-danger');
                } else {
                    jadwalPelajaranWrapper.classList.add('jadwal-wrapper-hidden');
                    toggleJadwalBtn.textContent = 'Tampilkan Jadwal';
                    toggleJadwalBtn.classList.remove('btn-danger');
                    toggleJadwalBtn.classList.add('btn-primary');
                }
            });
        }
    </script>
@endsection