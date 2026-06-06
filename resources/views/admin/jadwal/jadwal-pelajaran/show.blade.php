@extends('layouts.admin')

@section('content')
    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $jadwalPelajaran->id }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>{{ $jadwalPelajaran->kelas?->nama_kelas }}</td>
            </tr>
            <tr>
                <td>Hari</td>
                <td>{{ $jadwalPelajaran->hari?->nama_hari }}</td>
            </tr>
            <tr>
                <td>Jam Pelajaran</td>
                <td>
                    Jam ke-{{ $jadwalPelajaran->jamPelajaran?->nomor_jam }}
                    @if($jadwalPelajaran->jamPelajaran?->jam_mulai && $jadwalPelajaran->jamPelajaran?->jam_selesai)
                        — {{ $jadwalPelajaran->jamPelajaran->jam_mulai }} - {{ $jadwalPelajaran->jamPelajaran->jam_selesai }}
                    @endif
                </td>
            </tr>
            <tr>
                <td>Jenis Jadwal</td>
                <td>{{ $jadwalPelajaran->jenis_jadwal }}</td>
            </tr>
            <tr>
                <td>Guru</td>
                <td>{{ $jadwalPelajaran->guru?->nama_guru ?? '-' }}</td>
            </tr>
            <tr>
                <td>Mata Pelajaran</td>
                <td>{{ $jadwalPelajaran->mataPelajaran?->nama_mata_pelajaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ $jadwalPelajaran->is_aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
            </tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('admin.jadwal.jadwal-pelajaran.edit', $jadwalPelajaran) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection