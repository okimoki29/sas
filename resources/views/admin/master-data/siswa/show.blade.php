@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $siswa->id }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>{{ $siswa->kelas?->nama_kelas }}</td>
            </tr>
            <tr>
                <td>NIS</td>
                <td>{{ $siswa->nis }}</td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>{{ $siswa->nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td>{{ $siswa->nama_siswa }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>{{ $siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td>{{ $siswa->tempat_lahir ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>{{ $siswa->tanggal_lahir?->format('Y-m-d') ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $siswa->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Ayah</td>
                <td>{{ $siswa->nama_ayah ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td>{{ $siswa->nama_ibu ?? '-' }}</td>
            </tr>
            <tr>
                <td>No HP Wali</td>
                <td>{{ $siswa->no_hp_wali ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $siswa->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.master-data.siswa.edit', $siswa) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.master-data.siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection