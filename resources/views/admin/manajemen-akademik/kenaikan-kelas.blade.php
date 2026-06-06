@extends('layouts.admin')

@section('content')

<div class="card">

    <h2>Kenaikan Kelas</h2>

    <p class="section-note">
        Fitur ini digunakan saat pergantian tahun ajaran untuk memindahkan siswa aktif dari kelas asal ke kelas tujuan.
    </p>

    <div class="alert-error">
        <strong>Perhatian:</strong><br>
        Pastikan laporan semester, rekap absensi, dan jurnal mengajar sudah dicetak sebelum melakukan proses kenaikan kelas.
        Proses ini akan mengubah kelas siswa aktif secara langsung.
    </div>

    <form action="{{ route('admin.manajemen-akademik.kenaikan-kelas.proses') }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin memproses kenaikan kelas ini? Data kelas siswa akan berubah secara langsung.')">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="kelas_asal_id">Kelas Asal</label>

                <select name="kelas_asal_id" id="kelas_asal_id" required>
                    <option value="">-- Pilih Kelas Asal --</option>

                    @foreach($dataKelas as $kelas)
                        <option value="{{ $kelas->id }}" {{ old('kelas_asal_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="kelas_tujuan_id">Kelas Tujuan</label>

                <select name="kelas_tujuan_id" id="kelas_tujuan_id" required>
                    <option value="">-- Pilih Kelas Tujuan --</option>

                    @foreach($dataKelas as $kelas)
                        <option value="{{ $kelas->id }}" {{ old('kelas_tujuan_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">
                Proses Kenaikan Kelas
            </button>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection