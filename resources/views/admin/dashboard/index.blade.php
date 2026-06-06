@extends('layouts.admin')

@section('content')
    <div class="grid">
        <div class="stat-card">
            <h3>Total Tahun Ajaran</h3>
            <p>{{ $jumlahTahunAjaran }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Semester</h3>
            <p>{{ $jumlahSemester }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Kelas</h3>
            <p>{{ $jumlahKelas }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Guru</h3>
            <p>{{ $jumlahGuru }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Mata Pelajaran</h3>
            <p>{{ $jumlahMataPelajaran }}</p>
        </div>

        <div class="stat-card">
            <h3>Total Siswa</h3>
            <p>{{ $jumlahSiswa }}</p>
        </div>
    </div>

    <div class="card">
        <h2>Ringkasan Sistem</h2>
        <p class="section-note">
            Sampai tahap ini sistem sudah memiliki modul master data, periode aktif, jadwal pelajaran,
            absensi masuk, absensi keluar, jurnal mengajar, rekap admin, dan portal wali murid.
        </p>
    </div>

    <div class="grid">
        <div class="card">
            <h2>Akses Cepat Admin</h2>
            <div class="form-actions">
                <a href="{{ route('admin.master-data.siswa.index') }}" class="btn btn-primary">Kelola Siswa</a>
                <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}" class="btn btn-success">Kelola Jadwal</a>
                <a href="{{ route('admin.rekap.absensi.index') }}" class="btn btn-secondary">Lihat Rekap Absensi</a>
            </div>
        </div>

        <div class="card">
            <h2>Akses Cepat Guru</h2>
            <div class="form-actions">
                <a href="{{ route('guru.absensi.absensi-masuk.index') }}" class="btn btn-primary">Absensi Masuk</a>
                <a href="{{ route('guru.absensi.absensi-keluar.index') }}" class="btn btn-warning">Absensi Keluar</a>
                <a href="{{ route('guru.jurnal.jurnal-mengajar.index') }}" class="btn btn-success">Jurnal Mengajar</a>
            </div>
        </div>
    </div>
@endsection