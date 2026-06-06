@extends('layouts.admin')

@section('content')

<div class="card">
    <h2>Laporan Semester</h2>

    <p class="section-note">
        Halaman ini digunakan untuk mencetak laporan absensi dan jurnal mengajar sebagai arsip pembukuan akhir semester.
    </p>

    <div class="grid">

        <div class="card">
            <h2>Cetak Rekap Absensi Semester</h2>

            <form action="{{ route('admin.rekap.laporan-semester.absensi') }}" method="GET" target="_blank">

                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester_id" required>
                        <option value="">-- Pilih Semester --</option>
                        @foreach($dataSemester as $semester)
                            <option value="{{ $semester->id }}">
                                {{ $semester->nama_semester }}
                                -
                                {{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id">
                        <option value="">Semua Kelas</option>
                        @foreach($dataKelas as $kelas)
                            <option value="{{ $kelas->id }}">
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        Cetak Rekap Absensi
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Cetak Jurnal Mengajar Semester</h2>

            <form action="{{ route('admin.rekap.laporan-semester.jurnal') }}" method="GET" target="_blank">

                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester_id" required>
                        <option value="">-- Pilih Semester --</option>
                        @foreach($dataSemester as $semester)
                            <option value="{{ $semester->id }}">
                                {{ $semester->nama_semester }}
                                -
                                {{ $semester->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Guru</label>
                    <select name="guru_id">
                        <option value="">Semua Guru</option>
                        @foreach($dataGuru as $guru)
                            <option value="{{ $guru->id }}">
                                {{ $guru->nama_guru }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id">
                        <option value="">Semua Kelas</option>
                        @foreach($dataKelas as $kelas)
                            <option value="{{ $kelas->id }}">
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-warning">
                        Cetak Jurnal Mengajar
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection