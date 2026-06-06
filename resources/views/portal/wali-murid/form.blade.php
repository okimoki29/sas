@extends('layouts.portal')

@section('content')
    <div class="card">
        <h2>Form Akses Wali Murid</h2>
        <p style="margin-top: -6px; color: #6b7280; line-height: 1.6;">
            Silakan masukkan NIS dan token akses yang diberikan oleh pihak sekolah untuk melihat data absensi siswa.
        </p>

        <form method="POST" action="{{ route('portal.wali-murid.hasil') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input
                        type="text"
                        name="nis"
                        id="nis"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS siswa"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="token_akses">Token Akses</label>
                    <input
                        type="text"
                        name="token_akses"
                        id="token_akses"
                        value="{{ old('token_akses') }}"
                        placeholder="Masukkan token akses"
                        required
                    >
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Lihat Data Absensi</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Petunjuk Penggunaan</h2>

        <table class="detail-table">
            <tr>
                <td>Langkah 1</td>
                <td>Masukkan NIS siswa dengan benar.</td>
            </tr>
            <tr>
                <td>Langkah 2</td>
                <td>Masukkan token akses yang diberikan oleh admin sekolah.</td>
            </tr>
            <tr>
                <td>Langkah 3</td>
                <td>Klik tombol <strong>Lihat Data Absensi</strong> untuk menampilkan riwayat absensi siswa.</td>
            </tr>
            <tr>
                <td>Catatan</td>
                <td>Portal ini hanya dapat digunakan untuk melihat data absensi dan tidak dapat dipakai untuk mengubah data.</td>
            </tr>
        </table>
    </div>
@endsection