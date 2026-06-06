@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $mataPelajaran->id }}</td>
            </tr>
            <tr>
                <td>Kode Mata Pelajaran</td>
                <td>{{ $mataPelajaran->kode_mata_pelajaran }}</td>
            </tr>
            <tr>
                <td>Nama Mata Pelajaran</td>
                <td>{{ $mataPelajaran->nama_mata_pelajaran }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $mataPelajaran->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.master-data.mata-pelajaran.edit', $mataPelajaran) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.master-data.mata-pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection