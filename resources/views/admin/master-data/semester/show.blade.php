@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $semester->id }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>{{ $semester->tahunAjaran?->nama_tahun_ajaran }}</td>
            </tr>
            <tr>
                <td>Nama Semester</td>
                <td>{{ $semester->nama_semester }}</td>
            </tr>
            <tr>
                <td>Urutan Semester</td>
                <td>{{ $semester->urutan_semester }}</td>
            </tr>
            <tr>
                <td>Tanggal Mulai</td>
                <td>{{ $semester->tanggal_mulai?->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>{{ $semester->tanggal_selesai?->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $semester->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.master-data.semester.edit', $semester) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.master-data.semester.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection