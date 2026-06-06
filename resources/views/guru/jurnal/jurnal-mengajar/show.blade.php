@extends('layouts.guru')

@section('content')
    <style>
        .jurnal-detail-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .jurnal-hero {
            background: linear-gradient(135deg, #eff6ff 0%, #eef2ff 50%, #f5f3ff 100%);
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 22px;
        }

        .jurnal-hero-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
        }

        .jurnal-hero-title {
            margin: 0;
            font-size: 28px;
            color: #111827;
        }

        .jurnal-hero-subtitle {
            margin: 8px 0 0 0;
            color: #4b5563;
            line-height: 1.6;
        }

        .jurnal-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .jurnal-highlight-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .jurnal-highlight-item {
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .jurnal-highlight-label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .jurnal-highlight-value {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
            line-height: 1.4;
        }

        .jurnal-section-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .jurnal-section-title {
            margin: 0 0 16px 0;
            font-size: 20px;
            color: #111827;
        }

        .jurnal-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
        }

        .jurnal-info-box {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px 16px;
            background: #f8fafc;
        }

        .jurnal-info-box-label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .jurnal-info-box-value {
            font-size: 15px;
            color: #111827;
            line-height: 1.5;
            font-weight: 600;
        }

        .jurnal-content-block {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            background: #ffffff;
        }

        .jurnal-content-header {
            padding: 14px 18px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
            color: #111827;
        }

        .jurnal-content-body {
            padding: 18px;
            color: #374151;
            line-height: 1.8;
            white-space: pre-line;
        }

        .jurnal-content-empty {
            color: #9ca3af;
            font-style: italic;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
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
    </style>

    @php
        $tanggalJurnalFormatted = '-';
        if (!empty($jurnalMengajar->tanggal_jurnal)) {
            try {
                $tanggalJurnalFormatted = \Carbon\Carbon::parse($jurnalMengajar->tanggal_jurnal)->translatedFormat('d F Y');
            } catch (\Throwable $e) {
                $tanggalJurnalFormatted = (string) $jurnalMengajar->tanggal_jurnal;
            }
        }

        $jamPelajaran = $jurnalMengajar->jadwalPelajaran?->jamPelajaran;
        $jamMulaiFormatted = '-';
        $jamSelesaiFormatted = '-';

        if (!empty($jamPelajaran?->jam_mulai)) {
            try {
                $jamMulaiFormatted = \Carbon\Carbon::parse($jamPelajaran->jam_mulai)->format('H:i');
            } catch (\Throwable $e) {
                $jamMulaiFormatted = (string) $jamPelajaran->jam_mulai;
            }
        }

        if (!empty($jamPelajaran?->jam_selesai)) {
            try {
                $jamSelesaiFormatted = \Carbon\Carbon::parse($jamPelajaran->jam_selesai)->format('H:i');
            } catch (\Throwable $e) {
                $jamSelesaiFormatted = (string) $jamPelajaran->jam_selesai;
            }
        }

        $mapStatus = [
            'bolos' => 'Bolos',
            'izin_keluar' => 'Izin Keluar',
            'terlambat' => 'Terlambat',
            'tidak_masuk_kelas' => 'Tidak Masuk Kelas',
        ];
    @endphp

    <div class="jurnal-detail-wrapper">
        <div class="jurnal-hero">
            <div class="jurnal-hero-top">
                <div>
                    <h1 class="jurnal-hero-title">Detail Jurnal Mengajar</h1>
                    <p class="jurnal-hero-subtitle">
                        Ringkasan lengkap jurnal mengajar guru beserta catatan siswa yang tidak mengikuti pelajaran.
                    </p>
                </div>

                <span class="jurnal-badge">
                    ID Jurnal #{{ $jurnalMengajar->id }}
                </span>
            </div>

            <div class="jurnal-highlight-grid">
                <div class="jurnal-highlight-item">
                    <span class="jurnal-highlight-label">Mata Pelajaran</span>
                    <div class="jurnal-highlight-value">{{ $jurnalMengajar->mataPelajaran?->nama_mata_pelajaran ?? '-' }}</div>
                </div>

                <div class="jurnal-highlight-item">
                    <span class="jurnal-highlight-label">Guru</span>
                    <div class="jurnal-highlight-value">{{ $jurnalMengajar->guru?->nama_guru ?? '-' }}</div>
                </div>

                <div class="jurnal-highlight-item">
                    <span class="jurnal-highlight-label">Kelas</span>
                    <div class="jurnal-highlight-value">{{ $jurnalMengajar->kelas?->nama_kelas ?? '-' }}</div>
                </div>

                <div class="jurnal-highlight-item">
                    <span class="jurnal-highlight-label">Tanggal Jurnal</span>
                    <div class="jurnal-highlight-value">
                        {{ $tanggalJurnalFormatted }}
                    </div>
                </div>
            </div>
        </div>

        <div class="jurnal-section-card">
            <h2 class="jurnal-section-title">Informasi Akademik</h2>

            <div class="jurnal-info-grid">
                <div class="jurnal-info-box">
                    <span class="jurnal-info-box-label">Tahun Ajaran</span>
                    <div class="jurnal-info-box-value">
                        {{ $jurnalMengajar->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                    </div>
                </div>

                <div class="jurnal-info-box">
                    <span class="jurnal-info-box-label">Semester</span>
                    <div class="jurnal-info-box-value">
                        {{ $jurnalMengajar->semester?->nama_semester ?? '-' }}
                    </div>
                </div>

                <div class="jurnal-info-box">
                    <span class="jurnal-info-box-label">Hari</span>
                    <div class="jurnal-info-box-value">
                        {{ $jurnalMengajar->jadwalPelajaran?->hari?->nama_hari ?? '-' }}
                    </div>
                </div>

                <div class="jurnal-info-box">
                    <span class="jurnal-info-box-label">Jam Pelajaran Acuan</span>
                    <div class="jurnal-info-box-value">
                        @if($jamPelajaran)
                            Jam ke-{{ $jamPelajaran->nomor_jam ?? '-' }}
                            <br>
                            <span style="font-weight: normal; color: #4b5563;">
                                {{ $jamMulaiFormatted }} - {{ $jamSelesaiFormatted }}
                            </span>
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="jurnal-section-card">
            <h2 class="jurnal-section-title">Isi Jurnal</h2>

            <div style="display: grid; gap: 16px;">
                <div class="jurnal-content-block">
                    <div class="jurnal-content-header">Materi</div>
                    <div class="jurnal-content-body">
                        {{ $jurnalMengajar->materi }}
                    </div>
                </div>

                <div class="jurnal-content-block">
                    <div class="jurnal-content-header">Kegiatan Pembelajaran</div>
                    <div class="jurnal-content-body">
                        {{ $jurnalMengajar->kegiatan_pembelajaran }}
                    </div>
                </div>

                <div class="jurnal-content-block">
                    <div class="jurnal-content-header">Catatan</div>
                    <div class="jurnal-content-body">
                        @if($jurnalMengajar->catatan)
                            {{ $jurnalMengajar->catatan }}
                        @else
                            <span class="jurnal-content-empty">Tidak ada catatan tambahan.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="jurnal-section-card">
            <h2 class="jurnal-section-title">Siswa Tidak Mengikuti Pelajaran</h2>

            @if($jurnalMengajar->detailJurnalSiswa->isNotEmpty())
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($jurnalMengajar->detailJurnalSiswa as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $detail->siswa?->nis ?? '-' }}</td>
                                <td>{{ $detail->siswa?->nama_siswa ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusValue = $detail->status_keikutsertaan;
                                        $statusLabel = $mapStatus[$statusValue] ?? $statusValue;
                                        $statusClass = 'status-' . str_replace('_', '-', $statusValue);
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>{{ $detail->keterangan ?: '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="jurnal-content-block">
                    <div class="jurnal-content-body">
                        <span class="jurnal-content-empty">Tidak ada siswa yang dicatat bermasalah pada sesi pembelajaran ini.</span>
                    </div>
                </div>
            @endif
        </div>

        <div class="card">
            <div class="form-actions" style="margin-top: 0;">
                <a href="{{ route('guru.jurnal.jurnal-mengajar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection