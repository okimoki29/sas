@extends('layouts.guru')

@section('content')
    <style>
        .detail-page {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .hero-card {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fbff 100%);
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 22px;
        }

        .hero-card h1 {
            margin: 0 0 8px 0;
            font-size: 28px;
            color: #111827;
        }

        .hero-card p {
            margin: 0;
            color: #4b5563;
            line-height: 1.6;
        }

        .hero-meta {
            margin-top: 16px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        .section-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            border: 1px solid #e5e7eb;
        }

        .section-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .section-title-row h2 {
            margin: 0 0 6px 0;
            font-size: 22px;
        }

        .section-title-row p {
            margin: 0;
            color: #6b7280;
            line-height: 1.6;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .summary-box {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px;
        }

        .summary-box span {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .summary-box strong {
            display: block;
            font-size: 18px;
            color: #111827;
            line-height: 1.5;
        }

        .info-success-soft {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 12px;
            line-height: 1.6;
        }

        .detail-note {
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }
    </style>

    <div class="detail-page">
        <div class="hero-card">
            <h1>Detail Absensi Masuk</h1>
            <p>
                Ringkasan data kehadiran awal siswa untuk satu kelas pada tanggal tertentu, termasuk guru yang bertugas dan status kehadiran tiap siswa.
            </p>
            <div class="hero-meta">
                <span class="hero-badge">Mode: Absensi Awal</span>
                <span class="hero-badge">
                    @if($absensiHarian->tanggal_absensi instanceof \Carbon\Carbon)
                        {{ $absensiHarian->tanggal_absensi->translatedFormat('d F Y') }}
                    @else
                        {{ \Carbon\Carbon::parse($absensiHarian->tanggal_absensi)->translatedFormat('d F Y') }}
                    @endif
                </span>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Informasi Absensi</h2>
                    <p>Data utama absensi masuk yang telah tersimpan pada sistem.</p>
                </div>
            </div>

            <div class="summary-grid">
                <div class="summary-box">
                    <span>Kelas</span>
                    <strong>{{ $absensiHarian->kelas?->nama_kelas ?? '-' }}</strong>
                </div>

                <div class="summary-box">
                    <span>Tahun Ajaran</span>
                    <strong>{{ $absensiHarian->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</strong>
                </div>

                <div class="summary-box">
                    <span>Semester</span>
                    <strong>{{ $absensiHarian->semester?->nama_semester ?? '-' }}</strong>
                </div>

                <div class="summary-box">
                    <span>Guru Masuk</span>
                    <strong>{{ $absensiHarian->guruMasuk?->nama_guru ?? '-' }}</strong>
                </div>

                <div class="summary-box">
                    <span>Tanggal Absensi</span>
                    <strong>
                        @if($absensiHarian->tanggal_absensi instanceof \Carbon\Carbon)
                            {{ $absensiHarian->tanggal_absensi->translatedFormat('d F Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($absensiHarian->tanggal_absensi)->translatedFormat('d F Y') }}
                        @endif
                    </strong>
                </div>

                <div class="summary-box">
                    <span>Waktu Masuk</span>
                    <strong>{{ $absensiHarian->waktu_masuk ?? '-' }}</strong>
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Catatan dan Foto Kelas</h2>
                    <p>Catatan umum absensi masuk dan dokumentasi foto kelas yang diunggah guru.</p>
                </div>
            </div>

            <div class="info-success-soft" style="margin-bottom: 16px;">
                Absensi masuk ini telah dibuat oleh <strong>{{ $absensiHarian->guruMasuk?->nama_guru ?? '-' }}</strong>.
            </div>

            <table class="detail-table" style="margin-bottom: 18px;">
                <tr>
                    <td>Catatan Umum</td>
                    <td>{{ $absensiHarian->catatan ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Foto Kelas</td>
                    <td>
                        @if($absensiHarian->foto_kelas)
                            <a href="{{ asset('storage/' . $absensiHarian->foto_kelas) }}" target="_blank" class="btn btn-success">
                                Lihat Foto Kelas
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Detail Kehadiran Siswa</h2>
                    <p>Daftar status kehadiran siswa saat absensi masuk dilakukan.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Status Kehadiran</th>
                        <th>Catatan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($absensiHarian->detailAbsensiSiswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->siswa?->nama_siswa ?? '-' }}</td>
                            <td>{{ ucfirst($item->status_kehadiran) }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada detail absensi siswa.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <p class="detail-note" style="margin-top: 16px;">
                Data ini merepresentasikan kondisi awal kehadiran siswa pada saat pembelajaran dimulai.
            </p>
        </div>

        <div class="section-card">
            <div class="form-actions" style="margin-top: 0;">
                <a href="{{ route('guru.absensi.absensi-masuk.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection