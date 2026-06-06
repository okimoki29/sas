@extends('layouts.admin')

@section('content')
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 style="margin: 0 0 6px 0;">Detail Rekap Jurnal</h2>
                <p class="section-note" style="margin:0;">
                    Detail jurnal per jam pelajaran untuk kelompok data yang sama.
                </p>
            </div>

            <div>
                <a href="{{ route('admin.rekap.jurnal.index') }}" class="btn btn-primary">Kembali ke Rekap</a>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Informasi Umum</h2>

        <table class="detail-table">
            <tr>
                <td>Tanggal</td>
                <td>{{ $jurnalMengajar->tanggal_jurnal }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>{{ $jurnalMengajar->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>{{ $jurnalMengajar->semester?->nama_semester ?? '-' }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>{{ $jurnalMengajar->kelas?->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <td>Guru</td>
                <td>{{ $jurnalMengajar->guru?->nama_guru ?? '-' }}</td>
            </tr>
            <tr>
                <td>Mata Pelajaran</td>
                <td>{{ $jurnalMengajar->mataPelajaran?->nama_mata_pelajaran ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Detail Per Jam Pelajaran</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Jam Pelajaran</th>
                        <th>Materi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataDetailJurnal as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($item->jamPelajaran)
                                    Jam ke-{{ $item->jamPelajaran->nomor_jam }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->materi }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada detail jurnal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection