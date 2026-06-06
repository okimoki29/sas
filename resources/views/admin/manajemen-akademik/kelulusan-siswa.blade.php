@extends('layouts.admin')

@section('content')

<div class="card">

    <h2>Kelulusan Siswa</h2>

    <p class="section-note">
        Fitur ini digunakan untuk menonaktifkan siswa kelas akhir yang sudah lulus tanpa menghapus riwayat absensi dan jurnal.
    </p>

    <div class="alert-error">
        <strong>Perhatian:</strong><br>
        Pastikan laporan akhir tahun, rekap absensi, dan jurnal mengajar sudah dicetak sebelum memproses kelulusan siswa.
        Proses ini akan mengubah status siswa aktif menjadi tidak aktif.
    </div>

    <form action="{{ route('admin.manajemen-akademik.kelulusan-siswa.proses') }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin memproses kelulusan siswa pada kelas ini? Siswa akan dinonaktifkan sebagai alumni/lulus.')">

        @csrf

        <div class="form-group">
            <label for="kelas_id">Kelas yang Diluluskan</label>

            <select name="kelas_id" id="kelas_id" required>
                <option value="">-- Pilih Kelas --</option>

                @foreach($dataKelas as $kelas)
                    <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-danger">
                Proses Kelulusan Siswa
            </button>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection