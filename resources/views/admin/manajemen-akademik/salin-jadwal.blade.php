@extends('layouts.admin')

@section('content')

<div class="card">

    <h2>Salin Jadwal Semester</h2>

    <p class="section-note">
        Salin seluruh jadwal pelajaran dari semester asal ke semester tujuan.
    </p>

    <div class="alert-error">
        <strong>Perhatian:</strong><br>
        Semester tujuan harus kosong dan belum memiliki jadwal.
    </div>

    <form
        method="POST"
        action="{{ route('admin.manajemen-akademik.salin-jadwal.proses') }}"
        onsubmit="return confirm('Salin seluruh jadwal ke semester tujuan?')">

        @csrf

        <div class="form-grid">

            <div class="form-group">

                <label>Semester Asal</label>

                <select
                    name="semester_asal_id"
                    required>

                    <option value="">
                        Pilih Semester Asal
                    </option>

                    @foreach($dataSemester as $semester)

                        <option value="{{ $semester->id }}">
                            {{ $semester->nama_semester }}
                            -
                            {{ $semester->tahunAjaran?->nama_tahun_ajaran }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group">

                <label>Semester Tujuan</label>

                <select
                    name="semester_tujuan_id"
                    required>

                    <option value="">
                        Pilih Semester Tujuan
                    </option>

                    @foreach($dataSemester as $semester)

                        <option value="{{ $semester->id }}">
                            {{ $semester->nama_semester }}
                            -
                            {{ $semester->tahunAjaran?->nama_tahun_ajaran }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success">

                Salin Jadwal

            </button>

        </div>

    </form>

</div>

@endsection