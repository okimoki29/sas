@extends('layouts.guru')

@section('content')
    <style>
        .absensi-page {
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

        .info-success-soft {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 12px;
            line-height: 1.6;
        }

        .info-warning-soft {
            background: #fef3c7;
            color: #92400e;
            padding: 14px 16px;
            border-radius: 12px;
            line-height: 1.6;
        }

        .hero-card {
            background: linear-gradient(135deg, #fff7ed 0%, #fffaf5 100%);
            border: 1px solid #fed7aa;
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
            background: #ffedd5;
            color: #c2410c;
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

        .status-mini-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-mini-muted {
            background: #e5e7eb;
            color: #374151;
        }

        .personal-reminder-box {
            border: 1px solid #fed7aa;
            background: linear-gradient(135deg, #fff7ed 0%, #fffaf5 100%);
            border-radius: 16px;
            padding: 18px;
            margin-top: 18px;
        }

        .personal-reminder-box h3 {
            margin: 0 0 10px 0;
            color: #c2410c;
            font-size: 18px;
        }

        .personal-reminder-box p {
            margin: 0;
            line-height: 1.6;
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

        .highlight-table {
            margin-top: 18px;
        }

        .readonly-input {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .small-note {
            display: block;
            margin-top: 6px;
            color: #6b7280;
            font-size: 12px;
            line-height: 1.4;
        }

        .koreksi-box {
            margin-top: 8px;
            padding: 10px;
            border-radius: 10px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
        }
    </style>

    <div class="absensi-page">
        @if($semesterAktif)
            <div class="info-soft">
                <strong>Periode Semester Aktif:</strong><br>
                {{ $semesterAktif->nama_semester }} ({{ $semesterAktif->tanggal_mulai }} s.d. {{ $semesterAktif->tanggal_selesai }})
            </div>
        @else
            <div class="alert-error">
                Belum ada semester aktif. Atur periode aktif terlebih dahulu.
            </div>
        @endif

        <div class="hero-card">
            <h2>Absensi Keluar</h2>
            <p>
                Halaman ini digunakan untuk mencatat kondisi akhir kehadiran siswa per kelas.
                Jika siswa awalnya Alpha tetapi ternyata hadir di jam berikutnya, guru dapat mengoreksi menjadi Terlambat.
            </p>
            <div class="hero-meta">
                <span class="hero-badge">Mode: Absensi Akhir</span>
                <span class="hero-badge">{{ $labelHariIni }}</span>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pengingat Tugas Hari Ini</h2>
                    <p>
                        Sistem menampilkan guru terakhir akademik per kelas agar guru mudah mengetahui siapa yang bertugas menginput absensi keluar.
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
                        bertugas melakukan absensi keluar untuk kelas berikut.
                    </p>

                    <div class="table-wrapper highlight-table">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Jam Terakhir Akademik</th>
                                <th>Status Masuk</th>
                                <th>Status Keluar</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($tugasGuruDipilihHariIni as $item)
                                <tr>
                                    <td>{{ $item->nama_kelas }}</td>
                                    <td>
                                        Jam ke-{{ $item->nomor_jam ?? '-' }}
                                        @if($item->jam_mulai && $item->jam_selesai)
                                            <br>
                                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->absensi_masuk_sudah_ada)
                                            <span class="status-mini status-mini-success">Sudah Masuk</span>
                                        @else
                                            <span class="status-mini status-mini-danger">Belum Masuk</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->absensi_keluar_sudah_ada)
                                            <span class="status-mini status-mini-success">Sudah Keluar</span>
                                        @else
                                            <span class="status-mini status-mini-warning">Belum Keluar</span>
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
                        tidak tercatat sebagai guru terakhir akademik untuk kelas aktif pada hari ini.
                    </p>
                </div>
            @endif

            <div class="table-wrapper highlight-table">
                <table class="table">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Guru Penanggung Jawab</th>
                        <th>Jam Terakhir Akademik</th>
                        <th>Status Masuk</th>
                        <th>Status Keluar</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($dataPengingatHariIni as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_kelas }}</td>
                            <td>{{ $item->nama_guru }}</td>
                            <td>
                                Jam ke-{{ $item->nomor_jam ?? '-' }}
                                @if($item->jam_mulai && $item->jam_selesai)
                                    <br>
                                    {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                @endif
                            </td>
                            <td>
                                @if($item->absensi_masuk_sudah_ada)
                                    <span class="status-mini status-mini-success">Sudah Masuk</span>
                                @else
                                    <span class="status-mini status-mini-danger">Belum Masuk</span>
                                @endif
                            </td>
                            <td>
                                @if($item->absensi_keluar_sudah_ada)
                                    <span class="status-mini status-mini-success">Sudah Keluar</span>
                                @else
                                    <span class="status-mini status-mini-warning">Belum Keluar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data pengingat absensi keluar untuk hari ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pilih Kelas dan Tanggal Absensi</h2>
                    <p>
                        Pilih guru, kelas, dan tanggal untuk memunculkan form absensi keluar.
                    </p>
                </div>
            </div>

            <div class="form-panel">
                <form method="GET" action="{{ route('guru.absensi.absensi-keluar.index') }}">
                    <div class="form-group">
                        <label for="guru_id">Guru</label>
                        <select name="guru_id" id="guru_id" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach($dataGuru as $item)
                                <option value="{{ $item->id }}" {{ (string) $guruId === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_guru }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kelas_id">Kelas</label>
                        <select name="kelas_id" id="kelas_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($dataKelas as $item)
                                <option value="{{ $item->id }}" {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_absensi">Tanggal Absensi</label>
                        <input type="date" name="tanggal_absensi" id="tanggal_absensi" value="{{ $tanggalAbsensi }}" required>

                        <div id="peringatan-tanggal-absensi" style="display:none; margin-top:8px; padding:10px 12px; border-radius:10px; background:#fee2e2; color:#991b1b; font-size:14px;">
                            Tanggal absensi berada di luar rentang semester aktif.
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Tampilkan Form</button>
                    </div>
                </form>
            </div>
        </div>

        @if($kelasId && $tanggalAbsensi)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Validasi Guru Terakhir Akademik</h2>
                        <p>
                            Sistem memeriksa apakah guru yang dipilih sesuai dengan guru terakhir akademik pada jadwal aktif hari tersebut.
                        </p>
                    </div>
                </div>

                @if($pesanValidasiJadwal)
                    <div class="alert-error" style="margin-bottom: 0;">
                        {{ $pesanValidasiJadwal }}
                    </div>
                @else
                    <table class="detail-table">
                        <tr>
                            <td>Guru Terakhir Akademik</td>
                            <td>{{ $guruTerakhirAkademik?->nama_guru ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Guru Dipilih</td>
                            <td>
                                @php
                                    $guruDipilih = $dataGuru->firstWhere('id', (int) $guruId);
                                @endphp
                                {{ $guruDipilih?->nama_guru ?? '-' }}
                            </td>
                        </tr>
                    </table>
                @endif
            </div>
        @endif

        @if($kelasId && $tanggalAbsensi && !$pesanValidasiJadwal)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Informasi Absensi Masuk</h2>
                        <p>
                            Absensi keluar hanya dapat diinput jika absensi masuk sudah dibuat terlebih dahulu.
                        </p>
                    </div>
                </div>

                @if($absensiHarian)
                    <div class="info-success-soft">
                        Absensi masuk sudah dilakukan oleh
                        <strong>{{ $absensiHarian->guruMasuk?->nama_guru ?? '-' }}</strong>
                        @if($absensiHarian->waktu_masuk)
                            pada pukul <strong>{{ $absensiHarian->waktu_masuk }}</strong>
                        @endif
                        .
                    </div>
                @else
                    <div class="alert-error" style="margin-bottom: 0;">
                        Absensi masuk untuk kelas dan tanggal ini belum dilakukan.
                    </div>
                @endif
            </div>
        @endif

        @if($absensiHarian && !$absensiHarian->guru_keluar_id)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Form Absensi Keluar</h2>
                        <p>
                            Lengkapi status akhir kehadiran siswa untuk menutup absensi harian kelas.
                        </p>
                    </div>
                </div>

                <div class="info-warning-soft" style="margin-bottom: 18px;">
                    Siswa dengan status masuk <strong>sakit</strong> atau <strong>izin</strong> otomatis diberi status pulang
                    <strong>Tidak Tercatat</strong>. Siswa <strong>Alpha</strong> dapat dikoreksi menjadi
                    <strong>Terlambat</strong> jika ternyata hadir di jam berikutnya.
                </div>

                <table class="detail-table" style="margin-bottom: 20px;">
                    <tr>
                        <td>Kelas</td>
                        <td>{{ $absensiHarian->kelas?->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Absensi</td>
                        <td>
                            @if($absensiHarian->tanggal_absensi instanceof \Carbon\Carbon)
                                {{ $absensiHarian->tanggal_absensi->format('Y-m-d') }}
                            @else
                                {{ $absensiHarian->tanggal_absensi }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Guru Masuk</td>
                        <td>{{ $absensiHarian->guruMasuk?->nama_guru ?? '-' }}</td>
                    </tr>
                </table>

                <form action="{{ route('guru.absensi.absensi-keluar.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="guru_id" value="{{ $guruId }}">
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <input type="hidden" name="tanggal_absensi" value="{{ $tanggalAbsensi }}">

                    <div class="form-group">
                        <label for="catatan_keluar">Catatan Umum Keluar</label>
                        <textarea name="catatan_keluar" id="catatan_keluar" rows="3">{{ old('catatan_keluar') }}</textarea>
                    </div>

                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Status Masuk</th>
                                <th>Koreksi Alpha</th>
                                <th>Status Pulang</th>
                                <th>Jam Pulang Awal</th>
                                <th>Catatan</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($absensiHarian->detailAbsensiSiswa as $item)
                                @php
                                    $statusMasuk = $item->status_kehadiran;
                                    $isAlpha = $statusMasuk === 'alpha';
                                    $isIzinSakit = in_array($statusMasuk, ['sakit', 'izin'], true);
                                    $isTidakHadir = in_array($statusMasuk, ['sakit', 'izin', 'alpha'], true);

                                    $oldKoreksiAlpha = old("koreksi_alpha.{$item->siswa_id}", 'tetap_alpha');
                                    $oldJamDatangTerlambat = old("jam_datang_terlambat.{$item->siswa_id}");

                                    $oldStatusPulang = old(
                                        "status_pulang.{$item->siswa_id}",
                                        $isTidakHadir ? 'tidak_tercatat' : 'pulang'
                                    );

                                    $oldJamPulangAwal = old("jam_pulang_awal.{$item->siswa_id}");

                                    $oldCatatanPulang = old(
                                        "catatan_pulang.{$item->siswa_id}",
                                        $isTidakHadir ? 'Tidak hadir saat absensi masuk (' . ucfirst($statusMasuk) . ').' : ''
                                    );
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->siswa?->nis ?? '-' }}</td>
                                    <td>{{ $item->siswa?->nama_siswa ?? '-' }}</td>

                                    <td>
                                        @if($statusMasuk === 'hadir')
                                            <span class="status-mini status-mini-success">Hadir</span>
                                        @elseif($statusMasuk === 'sakit')
                                            <span class="status-mini status-mini-warning">Sakit</span>
                                        @elseif($statusMasuk === 'izin')
                                            <span class="status-mini status-mini-warning">Izin</span>
                                        @elseif($statusMasuk === 'terlambat')
                                            <span class="status-mini status-mini-warning">Terlambat</span>
                                        @else
                                            <span class="status-mini status-mini-danger">Alpha</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($isAlpha)
                                            <div class="koreksi-box">
                                                <select
                                                    name="koreksi_alpha[{{ $item->siswa_id }}]"
                                                    class="koreksi-alpha-select"
                                                    data-siswa-id="{{ $item->siswa_id }}"
                                                >
                                                    <option value="tetap_alpha" {{ $oldKoreksiAlpha === 'tetap_alpha' ? 'selected' : '' }}>
                                                        Tetap Alpha
                                                    </option>
                                                    <option value="terlambat" {{ $oldKoreksiAlpha === 'terlambat' ? 'selected' : '' }}>
                                                        Ubah menjadi Terlambat
                                                    </option>
                                                </select>

                                                <input
                                                    type="time"
                                                    name="jam_datang_terlambat[{{ $item->siswa_id }}]"
                                                    id="jam_datang_terlambat_{{ $item->siswa_id }}"
                                                    value="{{ $oldJamDatangTerlambat }}"
                                                    style="margin-top: 8px;"
                                                    class="jam-datang-terlambat-input"
                                                >

                                                <span class="small-note">
                                                    Isi jam datang jika siswa dikoreksi menjadi Terlambat.
                                                </span>
                                            </div>
                                        @else
                                            <span class="status-mini status-mini-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($isIzinSakit)
                                            <input type="hidden" name="status_pulang[{{ $item->siswa_id }}]" value="tidak_tercatat">
                                            <span class="status-mini status-mini-muted">Tidak Tercatat</span>
                                            <span class="small-note">Otomatis karena siswa izin/sakit saat absensi masuk.</span>
                                        @elseif($isAlpha)
                                            <select
                                                name="status_pulang[{{ $item->siswa_id }}]"
                                                class="status-pulang-select status-pulang-alpha-select"
                                                data-siswa-id="{{ $item->siswa_id }}"
                                            >
                                                <option value="tidak_tercatat" {{ $oldStatusPulang === 'tidak_tercatat' ? 'selected' : '' }}>
                                                    Tidak Tercatat
                                                </option>
                                                <option value="pulang" {{ $oldStatusPulang === 'pulang' ? 'selected' : '' }}>
                                                    Pulang
                                                </option>
                                                <option value="pulang_awal" {{ $oldStatusPulang === 'pulang_awal' ? 'selected' : '' }}>
                                                    Pulang Awal
                                                </option>
                                            </select>
                                            <span class="small-note">
                                                Jika tetap Alpha, status pulang otomatis menjadi Tidak Tercatat.
                                            </span>
                                        @else
                                            <select
                                                name="status_pulang[{{ $item->siswa_id }}]"
                                                class="status-pulang-select"
                                                data-siswa-id="{{ $item->siswa_id }}"
                                                required
                                            >
                                                <option value="pulang" {{ $oldStatusPulang === 'pulang' ? 'selected' : '' }}>Pulang</option>
                                                <option value="pulang_awal" {{ $oldStatusPulang === 'pulang_awal' ? 'selected' : '' }}>Pulang Awal</option>
                                                <option value="tidak_tercatat" {{ $oldStatusPulang === 'tidak_tercatat' ? 'selected' : '' }}>Tidak Tercatat</option>
                                            </select>
                                        @endif
                                    </td>

                                    <td>
                                        @if($isIzinSakit)
                                            <input
                                                type="time"
                                                name="jam_pulang_awal[{{ $item->siswa_id }}]"
                                                value=""
                                                class="readonly-input"
                                                readonly
                                            >
                                        @else
                                            <input
                                                type="time"
                                                name="jam_pulang_awal[{{ $item->siswa_id }}]"
                                                id="jam_pulang_awal_{{ $item->siswa_id }}"
                                                value="{{ $oldJamPulangAwal }}"
                                                class="jam-pulang-awal-input"
                                            >
                                            <span class="small-note">Wajib diisi jika status Pulang Awal.</span>
                                        @endif
                                    </td>

                                    <td>
                                        <input
                                            type="text"
                                            name="catatan_pulang[{{ $item->siswa_id }}]"
                                            id="catatan_pulang_{{ $item->siswa_id }}"
                                            value="{{ $oldCatatanPulang }}"
                                            placeholder="Opsional"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Absensi Keluar</button>
                    </div>
                </form>
            </div>
        @endif

        @if($absensiHarian && $absensiHarian->guru_keluar_id)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Absensi Keluar Sudah Ada</h2>
                        <p>
                            Absensi keluar untuk kelas dan tanggal ini sudah pernah dibuat.
                        </p>
                    </div>
                </div>

                <div class="info-success-soft">
                    Absensi keluar untuk kelas dan tanggal ini sudah dibuat oleh {{ $absensiHarian->guruKeluar?->nama_guru ?? '-' }}.
                </div>

                <div class="form-actions">
                    <a href="{{ route('guru.absensi.absensi-keluar.show', $absensiHarian) }}" class="btn btn-success">
                        Lihat Detail Absensi Keluar
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tanggalInput = document.getElementById('tanggal_absensi');
            const warningBox = document.getElementById('peringatan-tanggal-absensi');

            const semesterMulai = @json($semesterAktif?->tanggal_mulai);
            const semesterSelesai = @json($semesterAktif?->tanggal_selesai);

            function cekTanggalSemester() {
                if (!tanggalInput || !warningBox || !semesterMulai || !semesterSelesai) {
                    return;
                }

                const tanggalDipilih = tanggalInput.value;

                if (!tanggalDipilih) {
                    warningBox.style.display = 'none';
                    return;
                }

                if (tanggalDipilih < semesterMulai || tanggalDipilih > semesterSelesai) {
                    warningBox.style.display = 'block';
                } else {
                    warningBox.style.display = 'none';
                }
            }

            if (tanggalInput) {
                tanggalInput.addEventListener('change', cekTanggalSemester);
                tanggalInput.addEventListener('input', cekTanggalSemester);
                cekTanggalSemester();
            }

            function syncJamPulangAwal(selectElement) {
                const siswaId = selectElement.dataset.siswaId;
                const jamInput = document.getElementById('jam_pulang_awal_' + siswaId);

                if (!jamInput) {
                    return;
                }

                if (selectElement.value === 'pulang_awal') {
                    jamInput.removeAttribute('readonly');
                    jamInput.classList.remove('readonly-input');
                    jamInput.required = true;
                } else {
                    jamInput.value = '';
                    jamInput.required = false;
                    jamInput.setAttribute('readonly', 'readonly');
                    jamInput.classList.add('readonly-input');
                }
            }

            function syncKoreksiAlpha(selectElement) {
                const siswaId = selectElement.dataset.siswaId;
                const jamDatangInput = document.getElementById('jam_datang_terlambat_' + siswaId);
                const statusPulangSelect = document.querySelector('.status-pulang-alpha-select[data-siswa-id="' + siswaId + '"]');
                const catatanInput = document.getElementById('catatan_pulang_' + siswaId);

                if (!jamDatangInput) {
                    return;
                }

                if (selectElement.value === 'terlambat') {
                    jamDatangInput.removeAttribute('readonly');
                    jamDatangInput.classList.remove('readonly-input');
                    jamDatangInput.required = true;

                    if (statusPulangSelect && statusPulangSelect.value === 'tidak_tercatat') {
                        statusPulangSelect.value = 'pulang';
                    }

                    if (catatanInput && catatanInput.value.includes('Tidak hadir saat absensi masuk')) {
                        catatanInput.value = '';
                    }
                } else {
                    jamDatangInput.value = '';
                    jamDatangInput.required = false;
                    jamDatangInput.setAttribute('readonly', 'readonly');
                    jamDatangInput.classList.add('readonly-input');

                    if (statusPulangSelect) {
                        statusPulangSelect.value = 'tidak_tercatat';
                    }

                    if (catatanInput && catatanInput.value.trim() === '') {
                        catatanInput.value = 'Tidak hadir saat absensi masuk (Alpha).';
                    }
                }

                if (statusPulangSelect) {
                    syncJamPulangAwal(statusPulangSelect);
                }
            }

            document.querySelectorAll('.status-pulang-select').forEach(function (selectElement) {
                syncJamPulangAwal(selectElement);

                selectElement.addEventListener('change', function () {
                    syncJamPulangAwal(this);
                });
            });

            document.querySelectorAll('.koreksi-alpha-select').forEach(function (selectElement) {
                syncKoreksiAlpha(selectElement);

                selectElement.addEventListener('change', function () {
                    syncKoreksiAlpha(this);
                });
            });
        });
    </script>
@endsection