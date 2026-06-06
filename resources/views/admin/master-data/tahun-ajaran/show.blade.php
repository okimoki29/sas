@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $tahunAjaran->id }}</td>
            </tr>
            <tr>
                <td>Nama Tahun Ajaran</td>
                <td>{{ $tahunAjaran->nama_tahun_ajaran }}</td>
            </tr>
            <tr>
                <td>Tanggal Mulai</td>
                <td>{{ $tahunAjaran->tanggal_mulai?->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>{{ $tahunAjaran->tanggal_selesai?->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $tahunAjaran->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
            <tr>
                <td>Dibuat Pada</td>
                <td>{{ $tahunAjaran->created_at }}</td>
            </tr>
            <tr>
                <td>Diubah Pada</td>
                <td>{{ $tahunAjaran->updated_at }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.master-data.tahun-ajaran.edit', $tahunAjaran) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.master-data.tahun-ajaran.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection