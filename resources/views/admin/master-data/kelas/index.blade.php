@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="margin-bottom: 16px;">
            <a href="{{ url('/admin/master-data/kelas/create') }}" class="btn btn-primary">Tambah Kelas</a>
        </div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th width="260">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($dataKelas as $item)
                    <tr>
                        <td>{{ $dataKelas->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_kelas }}</td>
                        <td>{{ $item->nama_kelas }}</td>
                        <td>{{ $item->tingkat }}</td>
                        <td>{{ $item->kapasitas ?? '-' }}</td>
                        <td>
                            @if($item->is_aktif)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/admin/master-data/kelas/' . $item->id) }}" class="btn btn-success">Detail</a>
                            <a href="{{ url('/admin/master-data/kelas/' . $item->id . '/edit') }}" class="btn btn-warning">Ubah</a>

                            <form
                                action="{{ url('/admin/master-data/kelas/' . $item->id) }}"
                                method="POST"
                                style="display:inline-block;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data kelas.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $dataKelas->links() }}
        </div>
    </div>
@endsection