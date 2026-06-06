@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $kelas->id }}</td>
            </tr>
            <tr>
                <td>Kode Kelas</td>
                <td>{{ $kelas->kode_kelas }}</td>
            </tr>
            <tr>
                <td>Nama Kelas</td>
                <td>{{ $kelas->nama_kelas }}</td>
            </tr>
            <tr>
                <td>Tingkat</td>
                <td>{{ $kelas->tingkat }}</td>
            </tr>
            <tr>
                <td>Kapasitas</td>
                <td>{{ $kelas->kapasitas ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $kelas->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.master-data.kelas.edit', $kelas) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.master-data.kelas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection