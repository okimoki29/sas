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
            background: linear-gradient(135deg, #eff6ff 0%, #f8fbff 100%);
            border: 1px solid #dbeafe;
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

        .status-mini {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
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

        .personal-reminder-box {
            border: 1px solid #dbeafe;
            background: linear-gradient(135deg, #eff6ff 0%, #f8fbff 100%);
            border-radius: 16px;
            padding: 18px;
            margin-top: 18px;
        }

        .personal-reminder-box h3 {
            margin: 0 0 10px 0;
            color: #1d4ed8;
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
            <h2>Absensi Masuk</h2>
            <p>
                Halaman ini digunakan untuk mencatat kehadiran awal siswa per kelas. Penanggung jawab absensi masuk diambil dari guru pertama akademik pada jadwal aktif hari tersebut.
            </p>
            <div class="hero-meta">
                <span class="hero-badge">Mode: Absensi Awal</span>
                <span class="hero-badge">{{ $labelHariIni }}</span>
            </div>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pengingat Tugas Hari Ini</h2>
                    <p>
                        Sistem menampilkan guru pertama akademik per kelas agar guru mudah mengetahui siapa yang bertugas menginput absensi masuk.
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
                        bertugas melakukan absensi masuk untuk kelas berikut.
                    </p>

                    <div class="table-wrapper highlight-table">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Jam Pertama Akademik</th>
                                <th>Status Absensi Masuk</th>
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
                                        @if($item->absensi_sudah_ada)
                                            <span class="status-mini status-mini-success">Sudah Diinput</span>
                                        @else
                                            <span class="status-mini status-mini-warning">Belum Diinput</span>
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
                        tidak tercatat sebagai guru pertama akademik untuk kelas aktif pada hari ini.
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
                        <th>Jam Pertama Akademik</th>
                        <th>Status Absensi Hari Ini</th>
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
                                @if($item->absensi_sudah_ada)
                                    <span class="status-mini status-mini-success">Sudah Diinput</span>
                                @else
                                    <span class="status-mini status-mini-warning">Belum Diinput</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data pengingat absensi masuk untuk hari ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <p class="helper-note">
                Keterangan: penanggung jawab absensi masuk diambil dari guru pertama akademik pada jadwal aktif hari tersebut. Jadwal non-pelajaran seperti upacara, sholawat, atau senam tidak dijadikan acuan.
            </p>
        </div>

        <div class="section-card">
            <div class="section-title-row">
                <div>
                    <h2>Pilih Kelas dan Tanggal Absensi</h2>
                    <p>
                        Pilih guru, kelas, dan tanggal untuk memunculkan form absensi masuk.
                    </p>
                </div>
            </div>

            <div class="form-panel">
                <form method="GET" action="{{ route('guru.absensi.absensi-masuk.index') }}">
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
                        <h2>Validasi Guru Pertama Akademik</h2>
                        <p>
                            Sistem memeriksa apakah guru yang dipilih sesuai dengan guru pertama akademik pada jadwal aktif hari tersebut.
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
                            <td>Guru Pertama Akademik</td>
                            <td>{{ $guruPertamaAkademik?->nama_guru ?? '-' }}</td>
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

                    <p class="helper-note">
                        Pada tahap ini pemilihan guru masih manual untuk testing, namun sistem tetap memvalidasi bahwa guru yang dipilih harus sama dengan guru pertama akademik dari jadwal.
                    </p>
                @endif
            </div>
        @endif

        @if($absensiSudahAda)
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Absensi Sudah Ada</h2>
                        <p>
                            Absensi masuk untuk kelas dan tanggal ini sudah pernah dibuat.
                        </p>
                    </div>
                </div>

                <div class="info-success-soft">
                    Absensi masuk untuk kelas dan tanggal ini sudah dibuat oleh {{ $absensiSudahAda->guruMasuk?->nama_guru ?? '-' }}.
                </div>

                <div class="form-actions">
                    <a href="{{ route('guru.absensi.absensi-masuk.show', $absensiSudahAda) }}" class="btn btn-success">Lihat Detail Absensi</a>
                </div>
            </div>
        @endif

        @if(!$pesanValidasiJadwal && !$absensiSudahAda && $dataSiswa->isNotEmpty())
            <div class="section-card">
                <div class="section-title-row">
                    <div>
                        <h2>Form Absensi Masuk</h2>
                        <p>
                            Lengkapi kehadiran siswa, unggah foto kelas, lalu simpan absensi masuk.
                        </p>
                    </div>
                </div>

                <form action="{{ route('guru.absensi.absensi-masuk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="guru_id" value="{{ $guruId }}">
                    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                    <input type="hidden" name="tanggal_absensi" value="{{ $tanggalAbsensi }}">

                    <div class="form-group">
                        <label for="foto_kelas">Foto Kelas</label>
                        <input type="file" name="foto_kelas" id="foto_kelas" accept=".jpg,.jpeg,.png" required>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan Umum</label>
                        <textarea name="catatan" id="catatan" rows="3">{{ old('catatan') }}</textarea>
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
                            @foreach($dataSiswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->nama_siswa }}</td>
                                    <td>
                                        <select name="status_kehadiran[{{ $item->id }}]" required>
                                            <option value="hadir" {{ old("status_kehadiran.{$item->id}", 'hadir') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="sakit" {{ old("status_kehadiran.{$item->id}") === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="izin" {{ old("status_kehadiran.{$item->id}") === 'izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="alpha" {{ old("status_kehadiran.{$item->id}") === 'alpha' ? 'selected' : '' }}>Alpha</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="catatan_siswa[{{ $item->id }}]" value="{{ old("catatan_siswa.{$item->id}") }}">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Absensi Masuk</button>
                    </div>
                </form>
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
        });
    </script>
@endsection