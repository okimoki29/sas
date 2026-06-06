@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.guru.update', $guru) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nip">NIPY</label>
                <input
                    type="text"
                    name="nip"
                    id="nip"
                    value="{{ old('nip', $guru->nip) }}">
            </div>

            <div class="form-group">
                <label for="nuptk">NUPTK</label>
                <input
                    type="text"
                    name="nuptk"
                    id="nuptk"
                    value="{{ old('nuptk', $guru->nuptk) }}">
            </div>

            <div class="form-group">
                <label for="nama_guru">Nama Guru</label>
                <input
                    type="text"
                    name="nama_guru"
                    id="nama_guru"
                    value="{{ old('nama_guru', $guru->nama_guru) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>

                <select
                    name="jenis_kelamin"
                    id="jenis_kelamin"
                    required>

                    <option value="">
                        -- Pilih Jenis Kelamin --
                    </option>

                    <option
                        value="L"
                        {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'L' ? 'selected' : '' }}>
                        L
                    </option>

                    <option
                        value="P"
                        {{ old('jenis_kelamin', $guru->jenis_kelamin) === 'P' ? 'selected' : '' }}>
                        P
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label for="no_hp">No HP</label>

                <input
                    type="text"
                    name="no_hp"
                    id="no_hp"
                    value="{{ old('no_hp', $guru->no_hp) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $guru->email) }}">
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>

                <textarea
                    name="alamat"
                    id="alamat"
                    rows="4">{{ old('alamat', $guru->alamat) }}</textarea>
            </div>

            <div class="form-check">
                <input
                    type="checkbox"
                    name="is_aktif"
                    id="is_aktif"
                    value="1"
                    {{ old('is_aktif', $guru->is_aktif) ? 'checked' : '' }}>

                <label for="is_aktif">
                    Aktif
                </label>
            </div>

            <div class="form-actions">
                <button
                    type="submit"
                    class="btn btn-warning">
                    Update
                </button>

                <a
                    href="{{ route('admin.master-data.guru.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection