@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Detail Rekap Absensi</h2>
                <p class="section-note" style="margin: 0;">
                    Detail absensi masuk dan absensi keluar siswa pada tanggal terpilih.
                </p>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @if($previousAbsensi)
                    <a href="{{ route('admin.rekap.absensi.show', $previousAbsensi) }}" class="btn btn-secondary">Previous</a>
                @else
                    <span class="btn btn-secondary" style="opacity: .5; cursor: not-allowed;">Previous</span>
                @endif

                <a href="{{ route('admin.rekap.absensi.index') }}" class="btn btn-primary">Kembali ke Rekap</a>

                @if($nextAbsensi)
                    <a href="{{ route('admin.rekap.absensi.show', $nextAbsensi) }}" class="btn btn-secondary">Next</a>
                @else
                    <span class="btn btn-secondary" style="opacity: .5; cursor: not-allowed;">Next</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Absensi</h2>

        <table class="detail-table">
            <tr>
                <td>ID Absensi</td>
                <td>{{ $absensiHarian->id }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>{{ $absensiHarian->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>{{ $absensiHarian->semester?->nama_semester ?? '-' }}</td>
            </tr>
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
            <tr>
                <td>Waktu Masuk</td>
                <td>{{ $absensiHarian->waktu_masuk ?? '-' }}</td>
            </tr>
            <tr>
                <td>Guru Keluar</td>
                <td>{{ $absensiHarian->guruKeluar?->nama_guru ?? '-' }}</td>
            </tr>
            <tr>
                <td>Waktu Keluar</td>
                <td>{{ $absensiHarian->waktu_keluar ?? '-' }}</td>
            </tr>
            <tr>
                <td>Foto Kelas</td>
                <td>
                    @if($absensiHarian->foto_kelas)
                        <a href="{{ asset('storage/' . $absensiHarian->foto_kelas) }}" target="_blank" class="btn btn-success" style="padding: 6px 10px;">
                            Lihat Foto Kelas
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td>Catatan Masuk</td>
                <td>{{ $absensiHarian->catatan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Catatan Keluar</td>
                <td>{{ $absensiHarian->catatan_keluar ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2>Detail Absensi Masuk Siswa</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="120">NIS</th>
                        <th>Nama Siswa</th>
                        <th width="160">Status Kehadiran</th>
                        <th width="180">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensiHarian->detailAbsensiSiswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->siswa?->nama_siswa ?? '-' }}</td>
                            <td>{{ $item->status_kehadiran }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada detail absensi masuk siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Detail Absensi Keluar Siswa</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="120">NIS</th>
                        <th>Nama Siswa</th>
                        <th width="160">Status Pulang</th>
                        <th width="140">Jam Pulang Awal</th>
                        <th width="180">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensiHarian->detailAbsensiPulang as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->siswa?->nama_siswa ?? '-' }}</td>
                            <td>{{ $item->status_pulang ?? '-' }}</td>
                            <td>{{ $item->jam_pulang_awal ?? '-' }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada detail absensi keluar siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection