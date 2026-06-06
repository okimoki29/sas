@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.master-data.semester.update', $semester) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="tahun_ajaran_id">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" id="tahun_ajaran_id" required>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($dataTahunAjaran as $item)
                        <option value="{{ $item->id }}" {{ old('tahun_ajaran_id', $semester->tahun_ajaran_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nama_semester">Nama Semester</label>
                <input type="text" name="nama_semester" id="nama_semester" value="{{ old('nama_semester', $semester->nama_semester) }}" required>
            </div>

            <div class="form-group">
                <label for="urutan_semester">Urutan Semester</label>
                <input type="number" name="urutan_semester" id="urutan_semester" value="{{ old('urutan_semester', $semester->urutan_semester) }}" min="1" required>
            </div>

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $semester->tanggal_mulai?->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $semester->tanggal_selesai?->format('Y-m-d')) }}" required>
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif', $semester->is_aktif) ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('admin.master-data.semester.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection