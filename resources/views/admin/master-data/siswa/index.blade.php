@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Data Siswa</h2>
                <p class="section-note" style="margin: 0;">
                    Kelola data siswa dan akses portal wali murid per kelas.
                </p>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ route('portal.wali-murid.form') }}" class="btn btn-secondary" target="_blank">Portal</a>
                <a href="{{ route('admin.master-data.siswa.create') }}" class="btn btn-primary">+ Siswa</a>
            </div>
        </div>
    </div>

    @forelse($dataSiswaPerKelas as $namaKelas => $items)
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 16px;">
                <div>
                    <h2 style="margin: 0;">{{ $namaKelas }}</h2>
                    <p class="section-note" style="margin: 4px 0 0 0;">
                        Total siswa: {{ $items->total() }}
                    </p>
                </div>

                <span class="badge badge-success">{{ $items->total() }} Siswa</span>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="110">NIS</th>
                        <th>Nama Siswa</th>
                        <th width="60">JK</th>
                        <th width="90">Status</th>
                        <th width="260">Akses Portal</th>
                        <th width="320">Aksi</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($items as $item)
                        @php
                            $punyaAkses = $item->kode_akses && $item->token_akses;
                        @endphp

                        <tr>
                            <td>{{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}</td>
                            <td>{{ $item->nis }}</td>
                            <td><strong>{{ $item->nama_siswa }}</strong></td>
                            <td>{{ $item->jenis_kelamin }}</td>

                            <td>
                                @if($item->is_aktif)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                @if($punyaAkses)
                                    <div style="font-size: 12px; line-height: 1.6;">
                                        <div><strong>Kode:</strong> {{ $item->kode_akses }}</div>
                                        <div><strong>Token:</strong> {{ $item->token_akses }}</div>
                                    </div>
                                @else
                                    <span class="badge badge-danger">Belum Ada</span>
                                @endif
                            </td>

                            <td>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <a href="{{ route('admin.master-data.siswa.show', $item) }}" class="btn btn-success" style="padding: 6px 10px;">Detail</a>
                                        <a href="{{ route('admin.master-data.siswa.edit', $item) }}" class="btn btn-warning" style="padding: 6px 10px;">Edit</a>

                                        <form action="{{ route('admin.master-data.siswa.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data siswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" style="padding: 6px 10px;">Hapus</button>
                                        </form>
                                    </div>

                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <form action="{{ route('admin.master-data.siswa.generate-akses', $item) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-primary" style="padding: 6px 10px;">
                                                {{ $punyaAkses ? 'Generate Ulang' : 'Buat Akses' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.master-data.siswa.reset-token', $item) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-secondary" style="padding: 6px 10px;">Reset Token</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data siswa pada {{ $namaKelas }}.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->lastPage() > 1)
                <div style="margin-top: 16px; display: flex; justify-content: flex-end;">
                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        @if($items->onFirstPage())
                            <span style="padding: 8px 12px; border-radius: 8px; background: #e5e7eb; color: #9ca3af; font-size: 14px;">
                                Previous
                            </span>
                        @else
                            <a href="{{ $items->previousPageUrl() }}"
                               style="padding: 8px 12px; border-radius: 8px; background: #f3f4f6; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                                Previous
                            </a>
                        @endif

                        @for($page = 1; $page <= $items->lastPage(); $page++)
                            @if($page == $items->currentPage())
                                <span style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #2563eb; color: #ffffff; font-size: 14px; font-weight: bold;">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $items->url($page) }}"
                                   style="min-width: 38px; text-align: center; padding: 8px 12px; border-radius: 8px; background: #ffffff; color: #111827; text-decoration: none; font-size: 14px; border: 1px solid #d1d5db;">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if($items->hasMorePages())
                            <a href="{{ $items->nextPageUrl() }}"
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
    @empty
        <div class="card">
            Belum ada data siswa.
        </div>
    @endforelse
@endsection