@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Data Guru</h2>
                <p class="section-note" style="margin: 0;">
                    Kelola data guru aktif yang digunakan pada jadwal pelajaran, absensi, jurnal mengajar, dan akun login guru.
                </p>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('admin.master-data.guru.create') }}" class="btn btn-primary">+ Tambah Guru</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="140">NIPY</th>
                    <th>Nama Guru</th>
                    <th width="120">Jenis Kelamin</th>
                    <th width="140">No HP</th>
                    <th width="220">Email Login</th>
                    <th width="140">Status Akun</th>
                    <th width="100">Status Guru</th>
                    <th width="320">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($dataGuru as $item)
                    <tr>
                        <td>{{ $dataGuru->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nip ?: '-' }}</td>
                        <td><strong>{{ $item->nama_guru }}</strong></td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->no_hp ?: '-' }}</td>
                        <td>{{ $item->user?->email ?? '-' }}</td>
                        <td>
                            @if($item->user)
                                <span class="badge badge-success">Sudah Ada Akun</span>
                            @else
                                <span class="badge badge-warning">Belum Ada Akun</span>
                            @endif
                        </td>
                        <td>
                            @if($item->is_aktif)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="{{ route('admin.master-data.guru.show', $item) }}" class="btn btn-success" style="padding: 6px 10px;">Detail</a>
                                <a href="{{ route('admin.master-data.guru.edit', $item) }}" class="btn btn-warning" style="padding: 6px 10px;">Ubah</a>

                                @if($item->user)
                                    <form action="{{ route('admin.master-data.guru.reset-password', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Reset password guru ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="padding: 6px 10px;">Reset Password</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.master-data.guru.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 6px 10px;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">Belum ada data guru.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($dataGuru->lastPage() > 1)
            <div style="margin-top: 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="font-size: 13px; color: #6b7280;">
                    Menampilkan {{ $dataGuru->firstItem() }} sampai {{ $dataGuru->lastItem() }} dari {{ $dataGuru->total() }} data guru
                </div>

                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    @if($dataGuru->onFirstPage())
                        <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                            Previous
                        </span>
                    @else
                        <a href="{{ $dataGuru->previousPageUrl() }}"
                           style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                            Previous
                        </a>
                    @endif

                    @for($page = 1; $page <= $dataGuru->lastPage(); $page++)
                        @if($page == $dataGuru->currentPage())
                            <span style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #2563eb; color: #ffffff; font-size: 14px; font-weight: bold;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $dataGuru->url($page) }}"
                               style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #ffffff; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($dataGuru->hasMorePages())
                        <a href="{{ $dataGuru->nextPageUrl() }}"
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