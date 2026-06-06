@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('admin.master-data.semester.create') }}" class="btn btn-primary">Tambah Semester</a>
        </div>

        <table class="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Tahun Ajaran</th>
                <th>Nama Semester</th>
                <th>Urutan</th>
                <th>Periode</th>
                <th>Status</th>
                <th width="260">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($dataSemester as $item)
                <tr>
                    <td>{{ $dataSemester->firstItem() + $loop->index }}</td>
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
                    <td>
                        <a href="{{ route('admin.master-data.semester.show', $item) }}" class="btn btn-success">Detail</a>
                        <a href="{{ route('admin.master-data.semester.edit', $item) }}" class="btn btn-warning">Ubah</a>
                        <form action="{{ route('admin.master-data.semester.destroy', $item) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data semester.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $dataSemester->links() }}
        </div>
    </div>
@endsection