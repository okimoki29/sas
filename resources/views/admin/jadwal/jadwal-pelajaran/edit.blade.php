@extends('layouts.admin')

@section('content')
    <div class="card">
        <form action="{{ route('admin.jadwal.jadwal-pelajaran.update', $jadwalPelajaran) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($dataKelas as $item)
                        <option value="{{ $item->id }}" {{ old('kelas_id', $jadwalPelajaran->kelas_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="hari_id">Hari</label>
                <select name="hari_id" id="hari_id" required>
                    <option value="">-- Pilih Hari --</option>
                    @foreach($dataHari as $item)
                        <option value="{{ $item->id }}" {{ old('hari_id', $jadwalPelajaran->hari_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jam_pelajaran_id">Jam Pelajaran</label>
                <select name="jam_pelajaran_id" id="jam_pelajaran_id" required>
                    <option value="">-- Pilih Jam Pelajaran --</option>
                    @foreach($dataJamPelajaran as $item)
                        <option value="{{ $item->id }}" {{ old('jam_pelajaran_id', $jadwalPelajaran->jam_pelajaran_id) == $item->id ? 'selected' : '' }}>
                            Jam ke-{{ $item->nomor_jam }}
                            @if($item->jam_mulai && $item->jam_selesai)
                                — {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="jenis_jadwal">Jenis Jadwal</label>
                <select name="jenis_jadwal" id="jenis_jadwal" required>
                    <option value="">-- Pilih Jenis Jadwal --</option>
                    <option value="pelajaran" {{ old('jenis_jadwal', $jadwalPelajaran->jenis_jadwal) === 'pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                    <option value="non_pelajaran" {{ old('jenis_jadwal', $jadwalPelajaran->jenis_jadwal) === 'non_pelajaran' ? 'selected' : '' }}>Non Pelajaran</option>
                </select>
            </div>

            <div class="form-group">
                <label for="guru_id">Guru</label>
                <select name="guru_id" id="guru_id">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($dataGuru as $item)
                        <option value="{{ $item->id }}" {{ old('guru_id', $jadwalPelajaran->guru_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_guru }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mata_pelajaran_id">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($dataMataPelajaran as $item)
                        <option value="{{ $item->id }}" {{ old('mata_pelajaran_id', $jadwalPelajaran->mata_pelajaran_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_mata_pelajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_aktif" id="is_aktif" value="1" {{ old('is_aktif', $jadwalPelajaran->is_aktif) ? 'checked' : '' }}>
                <label for="is_aktif">Aktif</label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection