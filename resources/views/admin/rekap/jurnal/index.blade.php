@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Rekap Jurnal Mengajar</h2>
        <p class="section-note" style="margin-bottom: 0;">
            Rekap jurnal ditampilkan secara ringkas per tanggal, kelas, guru, dan mata pelajaran agar lebih cepat dibaca oleh admin.
        </p>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.rekap.jurnal.index') }}">
            <div class="form-grid">
                <div class="form-group">
                    <label for="semester_id">Semester</label>
                    <select name="semester_id" id="semester_id">
                        <option value="">-- Semua Semester --</option>
                        @foreach($dataSemester as $item)
                            <option value="{{ $item->id }}" {{ (string)$semesterId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->tahunAjaran?->nama_tahun_ajaran ?? '-' }} - {{ $item->nama_semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select name="kelas_id" id="kelas_id">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($dataKelas as $item)
                            <option value="{{ $item->id }}" {{ (string)$kelasId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="guru_id">Guru</label>
                    <select name="guru_id" id="guru_id">
                        <option value="">-- Semua Guru --</option>
                        @foreach($dataGuru as $item)
                            <option value="{{ $item->id }}" {{ (string)$guruId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->nama_guru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="mata_pelajaran_id">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" id="mata_pelajaran_id">
                        <option value="">-- Semua Mata Pelajaran --</option>
                        @foreach($dataMataPelajaran as $item)
                            <option value="{{ $item->id }}" {{ (string)$mataPelajaranId === (string)$item->id ? 'selected' : '' }}>
                                {{ $item->nama_mata_pelajaran }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $tanggalMulai }}">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $tanggalSelesai }}">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('admin.rekap.jurnal.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">Data Rekap Jurnal Ringkas</h2>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="100">Tanggal</th>
                        <th width="160">Semester</th>
                        <th width="100">Kelas</th>
                        <th width="150">Guru</th>
                        <th width="160">Mata Pelajaran</th>
                        <th width="90">Total Jam</th>
                        <th width="160">Rentang Jam</th>
                        <th>Ringkasan Materi</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataRekapJurnal as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal_jurnal }}</td>
                            <td>
                                {{ $item->semester?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                                - {{ $item->semester?->nama_semester ?? '-' }}
                            </td>
                            <td>{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->guru?->nama_guru ?? '-' }}</td>
                            <td>{{ $item->mataPelajaran?->nama_mata_pelajaran ?? '-' }}</td>
                            <td>{{ $item->jumlah_jam }} jam</td>
                            <td>{{ $item->rentang_jam }}</td>
                            <td>{{ $item->ringkasan_materi }}</td>
                            <td>
                                <a href="{{ route('admin.rekap.jurnal.show', $item->first_jurnal_id) }}" class="btn btn-success" style="padding: 6px 10px;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Belum ada data jurnal mengajar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection