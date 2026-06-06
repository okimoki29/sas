@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Rekap Absensi Siswa</h2>
                <p class="section-note" style="margin: 0;">
                    Rekap absensi harian siswa berdasarkan kelas dan bulan.
                </p>
            </div>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.rekap.absensi.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label for="semester_id">Semester</label>
                    <select name="semester_id" id="semester_id">
                        <option value="">-- Semua Semester --</option>
                        @foreach($dataSemester as $semester)
                            <option value="{{ $semester->id }}" {{ (string)$semesterId === (string)$semester->id ? 'selected' : '' }}>
                                {{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }} - {{ $semester->nama_semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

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
                    <label for="bulan">Bulan Rekap</label>
                    <input type="month" name="bulan" id="bulan" value="{{ $bulan }}">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Tampilkan Rekap</button>
                <a href="{{ route('admin.rekap.absensi.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Data Rekap Absensi</h2>
                <p class="section-note" style="margin: 0;">
                    Menampilkan data absensi sesuai filter yang dipilih.
                </p>
            </div>

            <div>
                <a href="{{ route('admin.rekap.absensi.cetak', request()->query()) }}" class="btn btn-success" target="_blank">
                    Rekap Data Absensi
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="120">Tanggal</th>
                    <th width="180">Semester</th>
                    <th width="120">Kelas</th>
                    <th width="160">Guru Masuk</th>
                    <th width="160">Guru Keluar</th>
                    <th width="120">Jml Siswa</th>
                    <th width="140">Status Keluar</th>
                    <th width="120">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($dataRekapAbsensi as $item)
                    <tr>
                        <td>{{ $dataRekapAbsensi->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal_absensi }}</td>
                        <td>
                            {{ $item->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                            - {{ $item->semester?->nama_semester ?? '-' }}
                        </td>
                        <td>{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->guruMasuk?->nama_guru ?? '-' }}</td>
                        <td>{{ $item->guruKeluar?->nama_guru ?? '-' }}</td>
                        <td>{{ $item->detail_absensi_siswa_count }}</td>
                        <td>
                            @if($item->guru_keluar_id)
                                <span class="badge badge-success">Sudah Keluar</span>
                            @else
                                <span class="badge badge-warning">Belum Keluar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.rekap.absensi.show', $item) }}" class="btn btn-success" style="padding: 6px 10px;">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">Belum ada data absensi untuk filter yang dipilih.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($dataRekapAbsensi->lastPage() > 1)
            <div style="margin-top: 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="font-size: 13px; color: #6b7280;">
                    Menampilkan {{ $dataRekapAbsensi->firstItem() }} sampai {{ $dataRekapAbsensi->lastItem() }} dari {{ $dataRekapAbsensi->total() }} data rekap
                </div>

                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    @if($dataRekapAbsensi->onFirstPage())
                        <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                            Previous
                        </span>
                    @else
                        <a href="{{ $dataRekapAbsensi->previousPageUrl() }}"
                           style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                            Previous
                        </a>
                    @endif

                    @for($page = 1; $page <= $dataRekapAbsensi->lastPage(); $page++)
                        @if($page == $dataRekapAbsensi->currentPage())
                            <span style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #2563eb; color: #ffffff; font-size: 14px; font-weight: bold;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $dataRekapAbsensi->url($page) }}"
                               style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #ffffff; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($dataRekapAbsensi->hasMorePages())
                        <a href="{{ $dataRekapAbsensi->nextPageUrl() }}"
                           style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                            Next
                        </a>
                    @else
                        <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                            Next
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection