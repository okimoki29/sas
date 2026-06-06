@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.mata-pelajaran.update', $mataPelajaran) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kode_mata_pelajaran">Kode Mata Pelajaran</label>
                <input type="text" name="kode_mata_pelajaran" id="kode_mata_pelajaran" value="{{ old('kode_mata_pelajaran', $mataPelajaran->kode_mata_pelajaran) }}" required>
            </div>

            <div class="form-group">
                <label for="nama_mata_pelajaran">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mata_pelajaran" id="nama_mata_pelajaran" value="{{ old('nama_mata_pelajaran', $mataPelajaran->nama_mata_pelajaran) }}" required>
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif', $mataPelajaran->is_aktif) ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('admin.master-data.mata-pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection