@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.tahun-ajaran.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_tahun_ajaran">Nama Tahun Ajaran</label>
                <input type="text" name="nama_tahun_ajaran" id="nama_tahun_ajaran" value="{{ old('nama_tahun_ajaran') }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.master-data.tahun-ajaran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection