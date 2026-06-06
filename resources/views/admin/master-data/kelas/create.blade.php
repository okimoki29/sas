@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.kelas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kode_kelas">Kode Kelas</label>
                <input type="text" name="kode_kelas" id="kode_kelas" value="{{ old('kode_kelas') }}" required>
            </div>

            <div class="form-group">
                <label for="nama_kelas">Nama Kelas</label>
                <input type="text" name="nama_kelas" id="nama_kelas" value="{{ old('nama_kelas') }}" required>
            </div>

            <div class="form-group">
                <label for="tingkat">Tingkat</label>
                <input type="text" name="tingkat" id="tingkat" value="{{ old('tingkat') }}" required>
            </div>

            <div class="form-group">
                <label for="kapasitas">Kapasitas</label>
                <input type="number" name="kapasitas" id="kapasitas" value="{{ old('kapasitas') }}" min="1">
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.master-data.kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection