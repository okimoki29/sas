@extends('layouts.admin')

@section('content')
    @php
        $kelasId = request()->segment(4);
    @endphp

    <div class="card">
        <h2 style="margin-top: 0;">Form Edit Kelas</h2>

        @if(!$kelasId)
            <div class="alert-error">
                ID kelas tidak ditemukan dari URL.
            </div>
        @else
            <form action="{{ url('/admin/master-data/kelas/' . $kelasId) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="kode_kelas">Kode Kelas</label>
                    <input
                        type="text"
                        name="kode_kelas"
                        id="kode_kelas"
                        value="{{ old('kode_kelas', $kelas->kode_kelas) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input
                        type="text"
                        name="nama_kelas"
                        id="nama_kelas"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tingkat">Tingkat</label>
                    <input
                        type="text"
                        name="tingkat"
                        id="tingkat"
                        value="{{ old('tingkat', $kelas->tingkat) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas</label>
                    <input
                        type="number"
                        name="kapasitas"
                        id="kapasitas"
                        value="{{ old('kapasitas', $kelas->kapasitas) }}"
                        min="0"
                    >
                </div>

                <div class="form-check">
                    <input
                        type="checkbox"
                        name="is_aktif"
                        id="is_aktif"
                        value="1"
                        {{ old('is_aktif', $kelas->is_aktif) ? 'checked' : '' }}
                    >
                    <label for="is_aktif" style="margin: 0;">Aktif</label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ url('/admin/master-data/kelas') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        @endif
    </div>
@endsection