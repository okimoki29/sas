@extends('layouts.admin')

@section('content')
    <style>
        .monitoring-filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .monitoring-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .monitoring-summary-card {
            border-radius: 16px;
            padding: 20px;
            color: #111827;
            border: 1px solid #e5e7eb;
            background: #ffffff;
        }

        .monitoring-summary-card h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
        }

        .monitoring-summary-card p {
            margin: 12px 0 0 0;
            font-size: 30px;
            font-weight: bold;
        }

        .summary-total {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }

        .summary-bolos {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        }

        .summary-izin {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        }

        .summary-terlambat {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }

        .summary-tidak-masuk {
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-bolos {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-izin-keluar {
            background: #fef3c7;
            color: #92400e;
        }

        .status-terlambat {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-tidak-masuk-kelas {
            background: #ede9fe;
            color: #6d28d9;
        }

        .monitoring-keterangan {
            color: #4b5563;
            line-height: 1.6;
        }

        .monitoring-empty {
            color: #9ca3af;
            font-style: italic;
        }

        .monitoring-meta {
            line-height: 1.6;
            color: #374151;
        }

        .monitoring-meta small {
            color: #6b7280;
        }
    </style>

    @php
        $mapStatus = [
            'bolos' => 'Bolos',
            'izin_keluar' => 'Izin Keluar',
            'terlambat' => 'Terlambat',
            'tidak_masuk_kelas' => 'Tidak Masuk Kelas',
        ];
    @endphp

    <div class="card">
        <h2 style="margin-top: 0;">Filter Monitoring Siswa</h2>
        <p class="section-note" style="margin-bottom: 18px;">
            Gunakan filter berikut untuk melihat siswa yang dicatat tidak mengikuti pelajaran pada jurnal mengajar guru.
        </p>

        <form method="GET" action="{{ route('admin.monitoring.jurnal-siswa.index') }}">
            <div class="monitoring-filter-grid">
                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select name="kelas_id" id="kelas_id">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($dataKelas as $kelas)
                            <option value="{{ $kelas->id }}" {{ (string)$kelasId === (string)$kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="guru_id">Guru</label>
                    <select name="guru_id" id="guru_id">
                        <option value="">-- Semua Guru --</option>
                        @foreach($dataGuru as $guru)
                            <option value="{{ $guru->id }}" {{ (string)$guruId === (string)$guru->id ? 'selected' : '' }}>
                                {{ $guru->nama_guru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="siswa_id">Siswa</label>
                    <select name="siswa_id" id="siswa_id">
                        <option value="">-- Semua Siswa --</option>
                        @foreach($dataSiswa as $siswa)
                            <option value="{{ $siswa->id }}" {{ (string)$siswaId === (string)$siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nis }} - {{ $siswa->nama_siswa }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status_keikutsertaan">Status</label>
                    <select name="status_keikutsertaan" id="status_keikutsertaan">
                        <option value="">-- Semua Status --</option>
                        @foreach($opsiStatus as $value => $label)
                            <option value="{{ $value }}" {{ (string)$statusKeikutsertaan === (string)$value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $tanggalMulai }}">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $tanggalSelesai }}">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('admin.monitoring.jurnal-siswa.index') }}" class="btn btn-secondary">Reset Filter</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Ringkasan Monitoring</h2>
        <p class="section-note" style="margin-bottom: 18px;">
            Ringkasan jumlah kejadian siswa yang tidak mengikuti pelajaran berdasarkan data jurnal guru.
        </p>

        <div class="monitoring-summary-grid">
            <div class="monitoring-summary-card summary-total">
                <h3>Total Kasus</h3>
                <p>{{ $totalKasus }}</p>
            </div>

            <div class="monitoring-summary-card summary-bolos">
                <h3>Bolos</h3>
                <p>{{ $jumlahBolos }}</p>
            </div>

            <div class="monitoring-summary-card summary-izin">
                <h3>Izin Keluar</h3>
                <p>{{ $jumlahIzinKeluar }}</p>
            </div>

            <div class="monitoring-summary-card summary-terlambat">
                <h3>Terlambat</h3>
                <p>{{ $jumlahTerlambat }}</p>
            </div>

            <div class="monitoring-summary-card summary-tidak-masuk">
                <h3>Tidak Masuk Kelas</h3>
                <p>{{ $jumlahTidakMasukKelas }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Data Monitoring Siswa</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
                </thead>
                <tbody>
                @forelse($dataMonitoring as $item)
                    <tr>
                        <td>{{ $dataMonitoring->firstItem() + $loop->index }}</td>
                        <td>
                            @if(optional($item->jurnalMengajar)->tanggal_jurnal)
                                {{ \Carbon\Carbon::parse($item->jurnalMengajar->tanggal_jurnal)->translatedFormat('d M Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="monitoring-meta">
                                <strong>{{ $item->siswa?->nama_siswa ?? '-' }}</strong><br>
                                <small>{{ $item->siswa?->nis ?? '-' }}</small>
                            </div>
                        </td>
                        <td>{{ $item->jurnalMengajar?->kelas?->nama_kelas ?? '-' }}</td>
                        <td>
                            <div class="monitoring-meta">
                                <strong>{{ $item->jurnalMengajar?->mataPelajaran?->nama_mata_pelajaran ?? '-' }}</strong><br>
                                <small>
                                    {{ $item->jurnalMengajar?->jadwalPelajaran?->hari?->nama_hari ?? '-' }}
                                    @if($item->jurnalMengajar?->jadwalPelajaran?->jamPelajaran?->nomor_jam)
                                        • Jam ke-{{ $item->jurnalMengajar->jadwalPelajaran->jamPelajaran->nomor_jam }}
                                    @endif
                                </small>
                            </div>
                        </td>
                        <td>{{ $item->jurnalMengajar?->guru?->nama_guru ?? '-' }}</td>
                        <td>
                            @php
                                $statusValue = $item->status_keikutsertaan;
                                $statusLabel = $mapStatus[$statusValue] ?? $statusValue;
                                $statusClass = 'status-' . str_replace('_', '-', $statusValue);
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="monitoring-keterangan">
                            {{ $item->keterangan ?: '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="monitoring-empty">Belum ada data monitoring siswa.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $dataMonitoring->links() }}
        </div>
    </div>
@endsection