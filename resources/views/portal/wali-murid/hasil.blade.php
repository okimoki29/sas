@extends('layouts.portal')

@section('content')
    <style>
        .portal-dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            align-items: start;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .summary-box {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px;
            background: #ffffff;
        }

        .summary-box h3 {
            font-size: 13px;
            margin: 0 0 8px;
            color: #374151;
        }

        .summary-box p {
            font-size: 24px;
            font-weight: 800;
            margin: 0;
            color: #111827;
        }

        .chart-compact {
            height: 240px !important;
        }

        .chart-mini {
            height: 210px !important;
        }

        .section-compact {
            margin-bottom: 16px;
        }

        @media (max-width: 900px) {
            .portal-dashboard-grid,
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="card section-compact">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
            <div>
                <h2 style="margin-bottom: 8px;">Hasil Portal Wali Murid</h2>
                <p style="margin: 0; color: #6b7280; line-height: 1.6;">
                    Ringkasan absensi dan catatan pembelajaran siswa.
                </p>
            </div>

            <div class="actions" style="margin-top: 0;">
                <a href="{{ route('portal.wali-murid.form') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="portal-dashboard-grid">
        <div class="card section-compact">
            <h2>Informasi Siswa</h2>

            <table class="detail-table">
                <tr>
                    <td>Nama Siswa</td>
                    <td>{{ $siswa->nama_siswa }}</td>
                </tr>
                <tr>
                    <td>NIS</td>
                    <td>{{ $siswa->nis }}</td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>
                        @if($siswa->is_aktif)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="card section-compact">
            <h2>Absensi Terakhir</h2>

            @if($absensiTerakhir)
                <table class="detail-table">
                    <tr>
                        <td>Tanggal</td>
                        <td>{{ $absensiTerakhir->tanggal_absensi?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Status Masuk</td>
                        <td>{{ ucfirst($absensiTerakhir->status_kehadiran ?? '-') }}</td>
                    </tr>
                    <tr>
                        <td>Status Pulang</td>
                        <td>{{ $absensiTerakhir->status_pulang ? ucfirst(str_replace('_', ' ', $absensiTerakhir->status_pulang)) : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Foto Kelas</td>
                        <td>
                            @if($absensiTerakhir->foto_kelas)
                                <a href="{{ asset('storage/' . $absensiTerakhir->foto_kelas) }}" target="_blank" class="btn btn-success">
                                    Lihat Foto
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>
            @else
                <div class="alert-error" style="margin-bottom: 0;">
                    Belum ada data absensi untuk siswa ini.
                </div>
            @endif
        </div>
    </div>

    <div class="card section-compact">
        <h2>Ringkasan Kehadiran</h2>

        <div class="summary-grid">
            <div class="summary-box">
                <h3>Hadir</h3>
                <p>{{ $ringkasanMasuk['hadir'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Sakit</h3>
                <p>{{ $ringkasanMasuk['sakit'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Izin</h3>
                <p>{{ $ringkasanMasuk['izin'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Alpha</h3>
                <p>{{ $ringkasanMasuk['alpha'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Ringkasan Pulang</h2>

        <div class="summary-grid">
            <div class="summary-box">
                <h3>Pulang</h3>
                <p>{{ $ringkasanPulang['pulang'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Pulang Awal</h3>
                <p>{{ $ringkasanPulang['pulang_awal'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Tidak Tercatat</h3>
                <p>{{ $ringkasanPulang['tidak_tercatat'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Total Riwayat</h3>
                <p>{{ $riwayatGabungan->count() }}</p>
            </div>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Ringkasan Catatan Pembelajaran</h2>

        <div class="summary-grid">
            <div class="summary-box">
                <h3>Bolos</h3>
                <p>{{ $ringkasanJurnalSiswa['bolos'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Izin Keluar</h3>
                <p>{{ $ringkasanJurnalSiswa['izin_keluar'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Terlambat</h3>
                <p>{{ $ringkasanJurnalSiswa['terlambat'] ?? 0 }}</p>
            </div>

            <div class="summary-box">
                <h3>Tidak Masuk Kelas</h3>
                <p>{{ $ringkasanJurnalSiswa['tidak_masuk_kelas'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Mata Pelajaran yang Perlu Diperhatikan</h2>
        <p style="margin-top:-6px; color:#6b7280; line-height:1.6;">
            Berdasarkan jurnal guru, berikut mata pelajaran yang memiliki catatan pembelajaran.
        </p>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Bolos</th>
                        <th>Izin Keluar</th>
                        <th>Terlambat</th>
                        <th>Tidak Masuk Kelas</th>
                        <th>Total Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapJurnalPerMapel as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_mata_pelajaran }}</td>
                            <td>{{ $item->bolos }}</td>
                            <td>{{ $item->izin_keluar }}</td>
                            <td>{{ $item->terlambat }}</td>
                            <td>{{ $item->tidak_masuk_kelas }}</td>
                            <td>
                                <span class="badge badge-warning">
                                    {{ $item->total_catatan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada catatan jurnal pembelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="chart-box chart-compact" style="margin-top:20px;">
            <canvas id="chartJurnalMapel"></canvas>
        </div>
    </div>

    <div class="portal-dashboard-grid">
        <div class="card section-compact">
            <h2>Grafik Absensi Masuk</h2>
            <div class="chart-box chart-mini">
                <canvas id="chartMasuk"></canvas>
            </div>
        </div>

        <div class="card section-compact">
            <h2>Grafik Absensi Pulang</h2>
            <div class="chart-box chart-mini">
                <canvas id="chartPulang"></canvas>
            </div>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Grafik Kehadiran Per Bulan</h2>

        <div class="chart-box chart-compact">
            <canvas id="chartBulanan"></canvas>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Rekap Bulanan</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th>Hadir</th>
                        <th>Sakit</th>
                        <th>Izin</th>
                        <th>Alpha</th>
                        <th>Pulang</th>
                        <th>Pulang Awal</th>
                        <th>Tidak Tercatat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapBulanan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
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
                            <td colspan="9">Belum ada data rekap bulanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card section-compact">
        <h2>Riwayat Absensi</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Status Masuk</th>
                        <th>Status Pulang</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Jam Pulang Awal</th>
                        <th>Catatan Masuk</th>
                        <th>Catatan Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatGabungan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal_absensi?->format('d-m-Y') ?? '-' }}</td>
                            <td>{{ $item->kelas ?? '-' }}</td>
                            <td>{{ $item->tahun_ajaran ?? '-' }}</td>
                            <td>{{ $item->semester ?? '-' }}</td>
                            <td>{{ ucfirst($item->status_kehadiran ?? '-') }}</td>
                            <td>{{ $item->status_pulang ? ucfirst(str_replace('_', ' ', $item->status_pulang)) : '-' }}</td>
                            <td>{{ $item->waktu_masuk ?? '-' }}</td>
                            <td>{{ $item->waktu_keluar ?? '-' }}</td>
                            <td>{{ $item->jam_pulang_awal ?? '-' }}</td>
                            <td>{{ $item->catatan_masuk ?: '-' }}</td>
                            <td>{{ $item->catatan_pulang ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12">Belum ada riwayat absensi siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const chartMasukData = @json($chartMasuk);
        const chartPulangData = @json($chartPulang);
        const chartBulananData = @json($chartBulanan);
        const chartJurnalMapelData = @json($chartJurnalMapel);

        if (document.getElementById('chartMasuk')) {
            new Chart(document.getElementById('chartMasuk'), {
                type: 'doughnut',
                data: {
                    labels: chartMasukData.labels,
                    datasets: [{
                        data: chartMasukData.data,
                        backgroundColor: ['#2563eb', '#f59e0b', '#16a34a', '#dc2626'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        if (document.getElementById('chartPulang')) {
            new Chart(document.getElementById('chartPulang'), {
                type: 'doughnut',
                data: {
                    labels: chartPulangData.labels,
                    datasets: [{
                        data: chartPulangData.data,
                        backgroundColor: ['#16a34a', '#f59e0b', '#6b7280'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        if (document.getElementById('chartBulanan')) {
            new Chart(document.getElementById('chartBulanan'), {
                type: 'bar',
                data: {
                    labels: chartBulananData.labels,
                    datasets: [
                        {
                            label: 'Hadir',
                            data: chartBulananData.hadir,
                            backgroundColor: '#2563eb'
                        },
                        {
                            label: 'Sakit',
                            data: chartBulananData.sakit,
                            backgroundColor: '#f59e0b'
                        },
                        {
                            label: 'Izin',
                            data: chartBulananData.izin,
                            backgroundColor: '#16a34a'
                        },
                        {
                            label: 'Alpha',
                            data: chartBulananData.alpha,
                            backgroundColor: '#dc2626'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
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

        if (document.getElementById('chartJurnalMapel')) {
            new Chart(document.getElementById('chartJurnalMapel'), {
                type: 'bar',
                data: {
                    labels: chartJurnalMapelData.labels,
                    datasets: [{
                        label: 'Total Catatan',
                        data: chartJurnalMapelData.data,
                        backgroundColor: '#f59e0b',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection