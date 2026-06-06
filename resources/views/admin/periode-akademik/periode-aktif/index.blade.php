@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Periode Aktif Saat Ini</h2>

        <table class="detail-table">
            <tr>
                <td>Tahun Ajaran Aktif</td>
                <td>{{ $tahunAjaranAktif?->nama_tahun_ajaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Semester Aktif</td>
                <td>
                    @if($semesterAktif)
                        {{ $semesterAktif->nama_semester }} ({{ $semesterAktif->tahunAjaran?->nama_tahun_ajaran }})
                    @else
                        -
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Ubah Periode Aktif</h2>

        <form action="{{ route('admin.periode-akademik.periode-aktif.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="tahun_ajaran_id">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" id="tahun_ajaran_id" required>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($dataTahunAjaran as $item)
                        <option value="{{ $item->id }}" {{ old('tahun_ajaran_id', $tahunAjaranAktif?->id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="semester_id">Semester</label>
                <select name="semester_id" id="semester_id" required>
                    <option value="">-- Pilih Semester --</option>
                    @foreach($dataSemester as $item)
                        <option value="{{ $item->id }}" {{ old('semester_id', $semesterAktif?->id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_semester }} — {{ $item->tahunAjaran?->nama_tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Periode Aktif</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Daftar Tahun Ajaran</h2>

        <table class="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama Tahun Ajaran</th>
                <th>Periode</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($dataTahunAjaran as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_tahun_ajaran }}</td>
                    <td>{{ $item->tanggal_mulai?->format('Y-m-d') }} s/d {{ $item->tanggal_selesai?->format('Y-m-d') }}</td>
                    <td>
                        @if($item->is_aktif)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data tahun ajaran.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Daftar Semester</h2>

        <table class="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Tahun Ajaran</th>
                <th>Nama Semester</th>
                <th>Urutan</th>
                <th>Periode</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($dataSemester as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tahunAjaran?->nama_tahun_ajaran }}</td>
                    <td>{{ $item->nama_semester }}</td>
                    <td>{{ $item->urutan_semester }}</td>
                    <td>{{ $item->tanggal_mulai?->format('Y-m-d') }} s/d {{ $item->tanggal_selesai?->format('Y-m-d') }}</td>
                    <td>
                        @if($item->is_aktif)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data semester.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection