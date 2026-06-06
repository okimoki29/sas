@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Rekap Per Siswa</h2>
        <p class="section-note">
            Lihat riwayat absensi siswa dari awal semester sampai akhir semester.
        </p>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.rekap.siswa.index') }}" id="form-rekap-siswa">
            <div class="form-grid">
                <div class="form-group">
                    <label for="semester_id">Semester</label>
                    <select name="semester_id" id="semester_id" required>
                        <option value="">-- Pilih Semester --</option>
                        @foreach($dataSemester as $item)
                            <option value="{{ $item->id }}" {{ (string)$semesterId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->tahunAjaran?->nama_tahun_ajaran ?? '-' }} - {{ $item->nama_semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select name="kelas_id" id="kelas_id">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($dataKelas as $item)
                            <option value="{{ $item->id }}" {{ (string)$kelasId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="siswa_id">Siswa</label>
                    <select name="siswa_id" id="siswa_id">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($dataSiswa as $item)
                            <option value="{{ $item->id }}" {{ (string)$siswaId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->nis }} - {{ $item->nama_siswa }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Tampilkan Rekap</button>
                <a href="{{ route('admin.rekap.siswa.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    @if($semester && $siswa)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                <div>
                    <h2 style="margin:0 0 6px 0;">Informasi Rekap</h2>
                    <p class="section-note" style="margin:0;">
                        Ringkasan kehadiran siswa selama semester terpilih.
                    </p>
                </div>

                <div>
                    <a href="{{ route('admin.rekap.siswa.pdf', request()->query()) }}" class="btn btn-success">
                        Export PDF Per Siswa
                    </a>
                </div>
            </div>

            <table class="detail-table" style="margin-top:16px;">
                <tr>
                    <td>Tahun Ajaran</td>
                    <td>{{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Semester</td>
                    <td>{{ $semester->nama_semester }}</td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>{{ $kelas?->nama_kelas ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nama Siswa</td>
                    <td>{{ $siswa->nama_siswa }}</td>
                </tr>
                <tr>
                    <td>NIS</td>
                    <td>{{ $siswa->nis }}</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>{{ $semester->tanggal_mulai }} s.d. {{ $semester->tanggal_selesai }}</td>
                </tr>
            </table>
        </div>

        <div class="grid">
            <div class="stat-card">
                <h3>Total Hadir</h3>
                <p>{{ $ringkasanMasuk['hadir'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Sakit</h3>
                <p>{{ $ringkasanMasuk['sakit'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Izin</h3>
                <p>{{ $ringkasanMasuk['izin'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Alpha</h3>
                <p>{{ $ringkasanMasuk['alpha'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Pulang</h3>
                <p>{{ $ringkasanKeluar['pulang'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Pulang Awal</h3>
                <p>{{ $ringkasanKeluar['pulang_awal'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Tidak Tercatat</h3>
                <p>{{ $ringkasanKeluar['tidak_tercatat'] ?? 0 }}</p>
            </div>
            <div class="stat-card">
                <h3>Total Hari Absensi</h3>
                <p>{{ $riwayatAbsensi->count() }}</p>
            </div>
        </div>

        <div class="card">
            <h2>Grafik Kehadiran Per Siswa</h2>
            <p class="section-note">Visual ringkas jumlah hadir, sakit, izin, dan alpha.</p>

            @php
                $maxGrafik = collect($grafikKehadiran)->max('nilai');
                $maxGrafik = $maxGrafik > 0 ? $maxGrafik : 1;
            @endphp

            <div style="margin-top: 16px; display: grid; gap: 14px;">
                @foreach($grafikKehadiran as $item)
                    @php
                        $persen = ($item['nilai'] / $maxGrafik) * 100;
                    @endphp

                    <div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:6px; font-size:14px;">
                            <strong>{{ $item['label'] }}</strong>
                            <span>{{ $item['nilai'] }}</span>
                        </div>
                        <div style="height: 18px; background:#e5e7eb; border-radius:999px; overflow:hidden;">
                            <div style="height:18px; width:{{ $persen }}%; background:#2563eb;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h2>Rekap Per Bulan Otomatis</h2>
            <p class="section-note">Akumulasi status kehadiran dan status pulang per bulan selama semester.</p>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr>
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
                            <td colspan="8">Belum ada rekap bulanan pada semester ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Riwayat Absensi Siswa</h2>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="120">Tanggal</th>
                        <th width="120">Status Masuk</th>
                        <th width="120">Status Pulang</th>
                        <th width="120">Waktu Masuk</th>
                        <th width="120">Waktu Keluar</th>
                        <th width="140">Pulang Awal</th>
                        <th width="180">Catatan Masuk</th>
                        <th width="180">Catatan Pulang</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($riwayatAbsensi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal_absensi }}</td>
                            <td>{{ $item->status_kehadiran }}</td>
                            <td>{{ $item->status_pulang ?? '-' }}</td>
                            <td>{{ $item->waktu_masuk ?? '-' }}</td>
                            <td>{{ $item->waktu_keluar ?? '-' }}</td>
                            <td>{{ $item->jam_pulang_awal ?? '-' }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                            <td>{{ $item->catatan_pulang ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Belum ada riwayat absensi siswa pada semester ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const semesterSelect = document.getElementById('semester_id');
            const kelasSelect = document.getElementById('kelas_id');
            const siswaSelect = document.getElementById('siswa_id');
            const form = document.getElementById('form-rekap-siswa');

            function submitUntukMuatSiswa() {
                if (semesterSelect.value !== '' && kelasSelect.value !== '') {
                    siswaSelect.value = '';
                    form.submit();
                }
            }

            kelasSelect.addEventListener('change', submitUntukMuatSiswa);

            semesterSelect.addEventListener('change', function () {
                if (kelasSelect.value !== '') {
                    siswaSelect.value = '';
                    form.submit();
                }
            });
        });
    </script>
@endsection