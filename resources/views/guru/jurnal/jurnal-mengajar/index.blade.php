@extends('layouts.guru')

@section('content')
    <style>
        .jurnal-page {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .info-soft {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 14px 16px;
            border-radius: 12px;
            line-height: 1.6;
        }

        .hero-card {
            background: linear-gradient(135deg, #f5f3ff 0%, #faf8ff 100%);
            border: 1px solid #ddd6fe;
            border-radius: 18px;
            padding: 22px;
        }

        .hero-card h2 {
            margin: 0 0 8px 0;
            font-size: 24px;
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
            background: #ede9fe;
            color: #6d28d9;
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

        .personal-reminder-box {
            border: 1px solid #ddd6fe;
            background: linear-gradient(135deg, #f5f3ff 0%, #faf8ff 100%);
            border-radius: 16px;
            padding: 18px;
            margin-top: 18px;
        }

        .personal-reminder-box h3 {
            margin: 0 0 10px 0;
            color: #6d28d9;
            font-size: 18px;
        }

        .personal-reminder-box p {
            margin: 0;
            line-height: 1.6;
            color: #374151;
        }

        .status-mini {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-mini-success {
            background: #dcfce7;
            color: #166534;
        }

        .status-mini-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .status-mini-muted {
            background: #e5e7eb;
            color: #374151;
        }

        .helper-note {
            margin-top: 14px;
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }

        .form-panel {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px;
        }

        .jurnal-section-card {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .jurnal-section-card h3 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: 18px;
            color: #111827;
        }

        .jurnal-meta-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .jurnal-meta-item {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .jurnal-meta-item strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #6b7280;
        }

        .jurnal-detail-siswa-wrapper {
            margin-top: 16px;
            padding: 14px;
            background: #ffffff;
            border: 1px dashed #d1d5db;
            border-radius: 14px;
        }

        .jurnal-detail-siswa-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .jurnal-detail-siswa-header h4 {
            margin: 0;
            font-size: 16px;
            color: #111827;
        }

        .jurnal-detail-siswa-note {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.5;
        }

        .detail-siswa-row {
            display: grid;
            grid-template-columns: 2fr 1.4fr 2fr auto;
            gap: 10px;
            align-items: end;
            margin-bottom: 12px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .detail-siswa-row:last-child {
            margin-bottom: 0;
        }

        .detail-siswa-empty {
            color: #9ca3af;
            font-style: italic;
            font-size: 14px;
            margin-top: 8px;
        }

        .detail-siswa-remove-btn {
            white-space: nowrap;
        }

        .jurnal-badge-info {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #ede9fe;
            color: #6d28d9;
            font-size: 12px;
            font-weight: bold;
        }

        .kelas-group-accordion {
            margin-top: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #ffffff;
            overflow: hidden;
        }

        .kelas-group-accordion summary {
            list-style: none;
            cursor: pointer;
            padding: 16px 18px;
            background: linear-gradient(135deg, #f5f3ff 0%, #faf8ff 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .kelas-group-accordion summary::-webkit-details-marker {
            display: none;
        }

        .kelas-group-title {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .kelas-group-title h3 {
            margin: 0;
            font-size: 18px;
            color: #111827;
        }

        .kelas-group-title p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .kelas-toggle-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #ede9fe;
            color: #6d28d9;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .kelas-group-content {
            padding: 0;
        }

        .empty-box {
            margin-top: 18px;
            padding: 16px;
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            color: #6b7280;
            background: #f9fafb;
            line-height: 1.6;
        }

        @media (max-width: 991px) {
            .detail-siswa-row {
                grid-template-columns: 1fr;
            }

            .kelas-group-accordion summary {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    @php
        $pengingatPerKelas = $dataPengingatHariIni->groupBy('nama_kelas');
    @endphp

    <div class="jurnal-page">
        @if($semesterAktif)
            <div class="info-soft">
                <strong>Periode Semester Aktif:</strong><br>
                {{ $semesterAktif->nama_semester }} ({{ $semesterAktif->tanggal_mulai }} s.d. {{ $semesterAktif->tanggal_selesai }})
            </div>
        @endif

        <div class="hero-card">
            <h2>Jurnal Mengajar</h2>
            <p>
                Halaman ini digunakan untuk mencatat kegiatan pembelajaran berdasarkan jadwal aktif guru, termasuk materi, kegiatan pembelajaran, catatan, dan siswa yang bermasalah pada sesi tertentu.
            </p>
            <div class="hero-meta">
                <span class="hero-badge">Mode: Monitoring Pembelajaran</span>
                <span class="hero-badge">{{ $labelHariIni }}</span>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pengingat Jurnal Hari Ini</h2>
                    <p>
                        Sistem menampilkan jadwal mengajar aktif hari ini. Jurnal yang belum masuk jamnya ditandai sebagai belum dimulai.
                    </p>
                </div>
                <span class="badge badge-warning">{{ $labelHariIni }}</span>
            </div>

            @if($guruId && $tugasGuruDipilihHariIni->isNotEmpty())
                <div class="personal-reminder-box">
                    <h3>Tugas Guru yang Dipilih Hari Ini</h3>
                    <p>
                        Guru yang dipilih pada form saat ini
                        <strong>{{ optional($dataGuru->firstWhere('id', (int) $guruId))->nama_guru ?? '-' }}</strong>
                        memiliki jadwal jurnal berikut pada hari ini.
                    </p>

                    <div class="table-wrapper" style="margin-top: 14px;">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Rentang Jam</th>
                                <th>Status Jurnal</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tugasGuruDipilihHariIni as $item)
                                <tr>
                                    <td>{{ $item->nama_kelas }}</td>
                                    <td>{{ $item->nama_mata_pelajaran }}</td>
                                    <td>
                                        Jam ke-{{ $item->nomor_jam_mulai }}
                                        @if($item->nomor_jam_mulai !== $item->nomor_jam_selesai)
                                            s.d. {{ $item->nomor_jam_selesai }}
                                        @endif
                                        <br>
                                        {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                    </td>
                                    <td>
                                        @if(($item->status_jurnal ?? null) === 'sudah_diisi')
                                            <span class="status-mini status-mini-success">Sudah Diisi</span>
                                        @elseif(($item->status_jurnal ?? null) === 'belum_dimulai')
                                            <span class="status-mini status-mini-muted">Belum Dimulai</span>
                                        @else
                                            <span class="status-mini status-mini-warning">Belum Diisi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif($guruId)
                <div class="personal-reminder-box">
                    <h3>Tugas Guru yang Dipilih Hari Ini</h3>
                    <p>
                        Guru yang dipilih pada form saat ini
                        <strong>{{ optional($dataGuru->firstWhere('id', (int) $guruId))->nama_guru ?? '-' }}</strong>
                        tidak memiliki jadwal pelajaran aktif pada hari ini.
                    </p>
                </div>
            @endif

            @forelse($pengingatPerKelas as $namaKelas => $itemsKelas)
                <details class="kelas-group-accordion">
                    <summary>
                        <div class="kelas-group-title">
                            <h3>{{ $namaKelas }}</h3>
                            <p>{{ $itemsKelas->count() }} jadwal jurnal pada hari ini</p>
                        </div>
                        <span class="kelas-toggle-badge">Tampilkan / Tutup</span>
                    </summary>

                    <div class="kelas-group-content">
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Guru</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Hari / Jam</th>
                                    <th>Status Jurnal</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($itemsKelas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nama_guru }}</td>
                                        <td>{{ $item->nama_mata_pelajaran }}</td>
                                        <td>
                                            {{ $item->nama_hari }}<br>
                                            Jam ke-{{ $item->nomor_jam_mulai }}
                                            @if($item->nomor_jam_mulai !== $item->nomor_jam_selesai)
                                                s.d. {{ $item->nomor_jam_selesai }}
                                            @endif
                                            <br>
                                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                        </td>
                                        <td>
                                            @if(($item->status_jurnal ?? null) === 'sudah_diisi')
                                                <span class="status-mini status-mini-success">Sudah Diisi</span>
                                            @elseif(($item->status_jurnal ?? null) === 'belum_dimulai')
                                                <span class="status-mini status-mini-muted">Belum Dimulai</span>
                                            @else
                                                <span class="status-mini status-mini-warning">Belum Diisi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </details>
            @empty
                <div class="empty-box">
                    Belum ada data pengingat jurnal untuk hari ini.
                </div>
            @endforelse

            <p class="helper-note">
                Keterangan: satu jurnal mewakili satu grup pelajaran yang berurutan untuk guru, kelas, dan mata pelajaran yang sama pada hari tersebut.
            </p>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pilih Kelas dan Tanggal Jurnal</h2>
                    <p>
                        Pilih guru, kelas, dan tanggal untuk memunculkan jadwal yang sudah boleh diisi sebagai jurnal.
                    </p>
                </div>
            </div>

            <div class="form-panel">
                <form method="GET" action="{{ route('guru.jurnal.jurnal-mengajar.index') }}">
                    <div class="form-group">
                        <label for="guru_id">Guru</label>
                        <select name="guru_id" id="guru_id" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($dataGuru as $guru)
                                <option value="{{ $guru->id }}" {{ (string) $guruId === (string) $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama_guru }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kelas_id">Kelas</label>
                        <select name="kelas_id" id="kelas_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($dataKelas as $kelas)
                                <option value="{{ $kelas->id }}" {{ (string) $kelasId === (string) $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_jurnal">Tanggal Jurnal</label>
                        <input type="date" name="tanggal_jurnal" id="tanggal_jurnal" value="{{ $tanggalJurnal }}" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Tampilkan Form</button>
                    </div>
                </form>
            </div>
        </div>

        @if($pesanValidasi)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Validasi Jadwal Mengajar</h2>
                        <p>
                            Sistem memeriksa kecocokan guru, kelas, tanggal, serta waktu mulai jadwal pelajaran.
                        </p>
                    </div>
                </div>

                <div class="alert-error" style="margin-bottom: 0;">
                    {{ $pesanValidasi }}
                </div>
            </div>
        @endif

        @if($dataGrupJadwalTersedia->isNotEmpty())
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Validasi Jadwal Mengajar</h2>
                        <p>
                            Ditemukan grup pelajaran yang sudah boleh diisi untuk guru, kelas, dan tanggal tersebut.
                        </p>
                    </div>
                </div>

                <div class="alert-success">
                    Ditemukan {{ $dataGrupJadwalTersedia->count() }} grup pelajaran yang sudah boleh diisi.
                </div>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Rentang Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($dataGrupJadwalTersedia as $index => $grup)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $grup['nama_hari'] }}</td>
                                <td>
                                    Jam ke-{{ $grup['nomor_jam_mulai'] }}
                                    @if($grup['nomor_jam_mulai'] !== $grup['nomor_jam_selesai'])
                                        s.d. {{ $grup['nomor_jam_selesai'] }}
                                    @endif
                                    <br>
                                    {{ \Carbon\Carbon::parse($grup['jam_mulai'])->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($grup['jam_selesai'])->format('H:i') }}
                                </td>
                                <td>{{ $grup['nama_mata_pelajaran'] }}</td>
                                <td>{{ $grup['nama_guru'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Form Input Jurnal Mengajar</h2>
                        <p>
                            Isi jurnal hanya untuk grup pelajaran yang sudah dimulai atau sudah lewat waktunya.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('guru.jurnal.jurnal-mengajar.store') }}">
                    @csrf
                    <input type="hidden" name="guru_id" value="{{ $guruId }}">
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <input type="hidden" name="tanggal_jurnal" value="{{ $tanggalJurnal }}">

                    @foreach($dataGrupJadwalTersedia as $index => $grup)
                        <div class="jurnal-section-card">
                            <h3>Jurnal Sesi {{ $index + 1 }}</h3>

                            <div class="jurnal-meta-box">
                                <div class="jurnal-meta-item">
                                    <strong>Hari</strong>
                                    <span>{{ $grup['nama_hari'] }}</span>
                                </div>

                                <div class="jurnal-meta-item">
                                    <strong>Jam</strong>
                                    <span>
                                        Jam ke-{{ $grup['nomor_jam_mulai'] }}
                                        @if($grup['nomor_jam_mulai'] !== $grup['nomor_jam_selesai'])
                                            s.d. {{ $grup['nomor_jam_selesai'] }}
                                        @endif
                                        <br>
                                        {{ \Carbon\Carbon::parse($grup['jam_mulai'])->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($grup['jam_selesai'])->format('H:i') }}
                                    </span>
                                </div>

                                <div class="jurnal-meta-item">
                                    <strong>Mata Pelajaran</strong>
                                    <span>{{ $grup['nama_mata_pelajaran'] }}</span>
                                </div>

                                <div class="jurnal-meta-item">
                                    <strong>Guru</strong>
                                    <span>{{ $grup['nama_guru'] }}</span>
                                </div>
                            </div>

                            <input type="hidden" name="jurnal[{{ $index }}][jadwal_pelajaran_id]" value="{{ $grup['jadwal_pelajaran_id'] }}">

                            <div class="form-group">
                                <label for="materi_{{ $index }}">Materi</label>
                                <textarea
                                    name="jurnal[{{ $index }}][materi]"
                                    id="materi_{{ $index }}"
                                    rows="4"
                                    required
                                >{{ old("jurnal.$index.materi") }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="kegiatan_pembelajaran_{{ $index }}">Kegiatan Pembelajaran</label>
                                <textarea
                                    name="jurnal[{{ $index }}][kegiatan_pembelajaran]"
                                    id="kegiatan_pembelajaran_{{ $index }}"
                                    rows="5"
                                    required
                                >{{ old("jurnal.$index.kegiatan_pembelajaran") }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="catatan_{{ $index }}">Catatan</label>
                                <textarea
                                    name="jurnal[{{ $index }}][catatan]"
                                    id="catatan_{{ $index }}"
                                    rows="3"
                                >{{ old("jurnal.$index.catatan") }}</textarea>
                            </div>

                            <div class="jurnal-detail-siswa-wrapper">
                                <div class="jurnal-detail-siswa-header">
                                    <div>
                                        <h4>Siswa Tidak Mengikuti Pelajaran</h4>
                                        <p class="jurnal-detail-siswa-note">
                                            Tambahkan hanya siswa yang bermasalah pada sesi ini, misalnya bolos, izin keluar, terlambat, atau tidak masuk kelas.
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        class="btn btn-warning add-detail-siswa-btn"
                                        data-index="{{ $index }}"
                                    >
                                        Tambah Siswa
                                    </button>
                                </div>

                                <span class="jurnal-badge-info">Opsional</span>

                                <div id="detail-siswa-container-{{ $index }}" style="margin-top: 12px;">
                                    @php
                                        $oldDetailSiswa = old("jurnal.$index.detail_siswa", []);
                                    @endphp

                                    @if(!empty($oldDetailSiswa))
                                        @foreach($oldDetailSiswa as $detailIndex => $detail)
                                            <div class="detail-siswa-row">
                                                <div class="form-group" style="margin-bottom: 0;">
                                                    <label>Siswa</label>
                                                    <select name="jurnal[{{ $index }}][detail_siswa][{{ $detailIndex }}][siswa_id]" required>
                                                        <option value="">-- Pilih Siswa --</option>
                                                        @foreach($dataSiswaKelas as $siswa)
                                                            <option value="{{ $siswa->id }}" {{ (string)($detail['siswa_id'] ?? '') === (string)$siswa->id ? 'selected' : '' }}>
                                                                {{ $siswa->nis }} - {{ $siswa->nama_siswa }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-group" style="margin-bottom: 0;">
                                                    <label>Status</label>
                                                    <select name="jurnal[{{ $index }}][detail_siswa][{{ $detailIndex }}][status_keikutsertaan]" required>
                                                        <option value="">-- Pilih Status --</option>
                                                        <option value="bolos" {{ ($detail['status_keikutsertaan'] ?? '') === 'bolos' ? 'selected' : '' }}>Bolos</option>
                                                        <option value="izin_keluar" {{ ($detail['status_keikutsertaan'] ?? '') === 'izin_keluar' ? 'selected' : '' }}>Izin Keluar</option>
                                                        <option value="terlambat" {{ ($detail['status_keikutsertaan'] ?? '') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                                        <option value="tidak_masuk_kelas" {{ ($detail['status_keikutsertaan'] ?? '') === 'tidak_masuk_kelas' ? 'selected' : '' }}>Tidak Masuk Kelas</option>
                                                    </select>
                                                </div>

                                                <div class="form-group" style="margin-bottom: 0;">
                                                    <label>Keterangan</label>
                                                    <input
                                                        type="text"
                                                        name="jurnal[{{ $index }}][detail_siswa][{{ $detailIndex }}][keterangan]"
                                                        value="{{ $detail['keterangan'] ?? '' }}"
                                                        placeholder="Opsional"
                                                    >
                                                </div>

                                                <div class="form-group" style="margin-bottom: 0;">
                                                    <button type="button" class="btn btn-danger remove-detail-siswa-btn detail-siswa-remove-btn">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="detail-siswa-empty">Belum ada siswa yang ditambahkan untuk sesi ini.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Jurnal</button>
                    </div>
                </form>
            </div>
        @endif

        @if($dataJurnalHariIni->isNotEmpty())
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Jurnal yang Sudah Dibuat Hari Ini</h2>
                        <p>
                            Ringkasan jurnal yang telah diinput untuk guru, kelas, dan tanggal yang dipilih.
                        </p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Pelajaran</th>
                            <th>Hari / Jam Acuan</th>
                            <th>Materi</th>
                            <th>Siswa Bermasalah</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($dataJurnalHariIni as $index => $jurnal)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ optional($jurnal->mataPelajaran)->nama_mata_pelajaran }}</td>
                                <td>
                                    {{ optional(optional($jurnal->jadwalPelajaran)->hari)->nama_hari }}<br>
                                    Jam ke-{{ optional(optional($jurnal->jadwalPelajaran)->jamPelajaran)->nomor_jam ?? '-' }}
                                </td>
                                <td>{{ $jurnal->materi }}</td>
                                <td>{{ $jurnal->detailJurnalSiswa->count() }}</td>
                                <td>
                                    <a href="{{ route('guru.jurnal.jurnal-mengajar.show', $jurnal) }}" class="btn btn-success">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <template id="detail-siswa-row-template">
        <div class="detail-siswa-row">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Siswa</label>
                <select data-name="siswa_id" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($dataSiswaKelas as $siswa)
                        <option value="{{ $siswa->id }}">{{ $siswa->nis }} - {{ $siswa->nama_siswa }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label>Status</label>
                <select data-name="status_keikutsertaan" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="bolos">Bolos</option>
                    <option value="izin_keluar">Izin Keluar</option>
                    <option value="terlambat">Terlambat</option>
                    <option value="tidak_masuk_kelas">Tidak Masuk Kelas</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label>Keterangan</label>
                <input type="text" data-name="keterangan" placeholder="Opsional">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <button type="button" class="btn btn-danger remove-detail-siswa-btn detail-siswa-remove-btn">
                    Hapus
                </button>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const template = document.getElementById('detail-siswa-row-template');

            function refreshEmptyState(container) {
                const rows = container.querySelectorAll('.detail-siswa-row');
                let empty = container.querySelector('.detail-siswa-empty');

                if (rows.length === 0) {
                    if (!empty) {
                        empty = document.createElement('div');
                        empty.className = 'detail-siswa-empty';
                        empty.textContent = 'Belum ada siswa yang ditambahkan untuk sesi ini.';
                        container.appendChild(empty);
                    }
                } else if (empty) {
                    empty.remove();
                }
            }

            document.querySelectorAll('.add-detail-siswa-btn').forEach(function (button) {
                button.addEventListener('click', function () {
                    const jurnalIndex = this.dataset.index;
                    const container = document.getElementById('detail-siswa-container-' + jurnalIndex);
                    const rowCount = container.querySelectorAll('.detail-siswa-row').length;

                    const clone = template.content.cloneNode(true);
                    const row = clone.querySelector('.detail-siswa-row');

                    row.querySelectorAll('[data-name]').forEach(function (field) {
                        const fieldName = field.getAttribute('data-name');
                        field.setAttribute('name', `jurnal[${jurnalIndex}][detail_siswa][${rowCount}][${fieldName}]`);
                    });

                    container.appendChild(row);
                    refreshEmptyState(container);
                });
            });

            document.addEventListener('click', function (event) {
                if (event.target.classList.contains('remove-detail-siswa-btn')) {
                    const row = event.target.closest('.detail-siswa-row');
                    const container = row.parentElement;
                    row.remove();
                    refreshEmptyState(container);
                }
            });

            document.querySelectorAll('[id^="detail-siswa-container-"]').forEach(function (container) {
                refreshEmptyState(container);
            });
        });
    </script>
@endsection