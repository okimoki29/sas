@extends('layouts.admin')

@section('content')

<div class="card">

    <h2>Manajemen Periode Akademik</h2>

    <p class="section-note">
        Halaman ini digunakan untuk mengelola pergantian semester dan tahun ajaran serta arsip data akademik sekolah.
    </p>

    <table class="detail-table">

        <tr>
            <td>Semester Aktif</td>
            <td>
                Kelola semester dan tahun ajaran aktif melalui menu Periode Aktif.
            </td>
        </tr>

        <tr>
            <td>Arsip Semester</td>
            <td>
                Gunakan menu Rekap untuk mencetak laporan absensi dan jurnal mengajar semester berjalan.
            </td>
        </tr>

        <tr>
            <td>Pergantian Tahun Ajaran</td>
            <td>
                Lakukan backup laporan, naikkan kelas siswa, nonaktifkan alumni, dan tambahkan siswa baru.
            </td>
        </tr>

        <tr>
            <td>Mata Pelajaran</td>
            <td>
                Tidak perlu dihapus setiap semester karena tetap digunakan selama kurikulum sekolah tidak berubah.
            </td>
        </tr>

        <tr>
            <td>Data Guru</td>
            <td>
                Tetap disimpan dan digunakan pada semester maupun tahun ajaran berikutnya.
            </td>
        </tr>

        <tr>
            <td>Data Absensi & Jurnal</td>
            <td>
                Tidak dihapus agar tetap tersedia sebagai arsip dan laporan semester.
            </td>
        </tr>

    </table>

    <div class="form-actions">

        <a href="{{ route('admin.periode-akademik.periode-aktif.index') }}"
            class="btn btn-primary">

            Buka Periode Aktif

        </a>

        <a href="{{ route('admin.rekap.absensi.index') }}"
            class="btn btn-success">

            Rekap Absensi

        </a>

        <a href="{{ route('admin.rekap.jurnal.index') }}"
            class="btn btn-warning">

            Rekap Jurnal

        </a>

    </div>

</div>

@endsection