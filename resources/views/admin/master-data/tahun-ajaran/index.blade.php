@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('admin.master-data.tahun-ajaran.create') }}" class="btn btn-primary">Tambah Tahun Ajaran</a>
        </div>

        <table class="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama Tahun Ajaran</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th width="260">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($dataTahunAjaran as $item)
                <tr>
                    <td>{{ $dataTahunAjaran->firstItem() + $loop->index }}</td>
                    <td>{{ $item->nama_tahun_ajaran }}</td>
                    <td>{{ $item->tanggal_mulai?->format('Y-m-d') }}</td>
                    <td>{{ $item->tanggal_selesai?->format('Y-m-d') }}</td>
                    <td>
                        @if($item->is_aktif)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.master-data.tahun-ajaran.show', $item) }}" class="btn btn-success">Detail</a>
                        <a href="{{ route('admin.master-data.tahun-ajaran.edit', $item) }}" class="btn btn-warning">Ubah</a>
                        <form action="{{ route('admin.master-data.tahun-ajaran.destroy', $item) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data tahun ajaran.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $dataTahunAjaran->links() }}
        </div>
    </div>
@endsection