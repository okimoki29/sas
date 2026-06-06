@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Data Mata Pelajaran</h2>
                <p class="section-note" style="margin: 0;">
                    Kelola daftar mata pelajaran yang digunakan dalam jadwal pelajaran dan jurnal mengajar.
                </p>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.master-data.mata-pelajaran.create') }}" class="btn btn-primary">+ Tambah Mata Pelajaran</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th width="60">No</th>
                    <th width="180">Kode Mata Pelajaran</th>
                    <th>Nama Mata Pelajaran</th>
                    <th width="110">Status</th>
                    <th width="240">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($dataMataPelajaran as $item)
                    <tr>
                        <td>{{ $dataMataPelajaran->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_mata_pelajaran }}</td>
                        <td><strong>{{ $item->nama_mata_pelajaran }}</strong></td>
                        <td>
                            @if($item->is_aktif)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="{{ route('admin.master-data.mata-pelajaran.show', $item) }}" class="btn btn-success" style="padding: 6px 10px;">Detail</a>
                                <a href="{{ route('admin.master-data.mata-pelajaran.edit', $item) }}" class="btn btn-warning" style="padding: 6px 10px;">Ubah</a>

                                <form action="{{ route('admin.master-data.mata-pelajaran.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 6px 10px;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data mata pelajaran.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($dataMataPelajaran->lastPage() > 1)
            <div style="margin-top: 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="font-size: 13px; color: #6b7280;">
                    Menampilkan {{ $dataMataPelajaran->firstItem() }} sampai {{ $dataMataPelajaran->lastItem() }} dari {{ $dataMataPelajaran->total() }} data mata pelajaran
                </div>

                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    @if($dataMataPelajaran->onFirstPage())
                        <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                            Previous
                        </span>
                    @else
                        <a href="{{ $dataMataPelajaran->previousPageUrl() }}"
                           style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                            Previous
                        </a>
                    @endif

                    @for($page = 1; $page <= $dataMataPelajaran->lastPage(); $page++)
                        @if($page == $dataMataPelajaran->currentPage())
                            <span style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #2563eb; color: #ffffff; font-size: 14px; font-weight: bold;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $dataMataPelajaran->url($page) }}"
                               style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #ffffff; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($dataMataPelajaran->hasMorePages())
                        <a href="{{ $dataMataPelajaran->nextPageUrl() }}"
                           style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                            Next
                        </a>
                    @else
                        <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                            Next
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection