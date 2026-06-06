@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.siswa.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($dataKelas as $item)
                        <option value="{{ $item->id }}" {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required>
            </div>

            <div class="form-group">
                <label for="nisn">NISN</label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}">
            </div>

            <div class="form-group">
                <label for="nama_siswa">Nama Siswa</label>
                <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa') }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>L</option>
                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>P</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tempat_lahir">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}">
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" rows="4">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label for="nama_ayah">Nama Ayah</label>
                <input type="text" name="nama_ayah" id="nama_ayah" value="{{ old('nama_ayah') }}">
            </div>

            <div class="form-group">
                <label for="nama_ibu">Nama Ibu</label>
                <input type="text" name="nama_ibu" id="nama_ibu" value="{{ old('nama_ibu') }}">
            </div>

            <div class="form-group">
                <label for="no_hp_wali">No HP Wali</label>
                <input type="text" name="no_hp_wali" id="no_hp_wali" value="{{ old('no_hp_wali') }}">
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.master-data.siswa.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection