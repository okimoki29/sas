@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Detail Guru</h2>
        <p class="section-note">
            Informasi lengkap data guru dan akun login sistem.
        </p>
    </div>

    <div class="card">
        <table class="detail-table">
            <tr>
                <td>ID</td>
                <td>{{ $guru->id }}</td>
            </tr>

            <tr>
                <td>NIPY</td>
                <td>{{ $guru->nip ?? '-' }}</td>
            </tr>

            <tr>
                <td>NUPTK</td>
                <td>{{ $guru->nuptk ?? '-' }}</td>
            </tr>

            <tr>
                <td>Nama Guru</td>
                <td>{{ $guru->nama_guru }}</td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>{{ $guru->jenis_kelamin }}</td>
            </tr>

            <tr>
                <td>No HP</td>
                <td>{{ $guru->no_hp ?? '-' }}</td>
            </tr>

            <tr>
                <td>Email Guru</td>
                <td>{{ $guru->email ?? '-' }}</td>
            </tr>

            <tr>
                <td>Email Login</td>
                <td>{{ $guru->user?->email ?? '-' }}</td>
            </tr>

            <tr>
                <td>Status Akun</td>
                <td>
                    @if($guru->user)
                        <span class="badge badge-success">
                            Sudah Ada Akun
                        </span>
                    @else
                        <span class="badge badge-danger">
                            Belum Ada Akun
                        </span>
                    @endif
                </td>
            </tr>

            <tr>
                <td>Password Login Terbaru</td>
                <td>
                    @if($guru->user)
                        <div style="display:flex; flex-direction:column; gap:8px;">
                            <div>
                                <span class="badge badge-warning">
                                    Password Tersimpan
                                </span>
                            </div>

                            <div style="
                                display:inline-block;
                                padding:10px 14px;
                                border-radius:10px;
                                background:#f8fafc;
                                border:1px solid #d1d5db;
                                font-size:16px;
                                font-weight:bold;
                                color:#dc2626;
                                width:fit-content;
                            ">
                                {{ $guru->user->password_reset_terakhir ?? 'Belum pernah direset' }}
                            </div>

                            <div style="
                                font-size:13px;
                                color:#6b7280;
                                line-height:1.6;
                            ">
                                Password yang ditampilkan di sini adalah password terakhir yang disimpan saat admin melakukan reset password.
                            </div>
                        </div>
                    @else
                        <span style="color:#6b7280;">
                            Belum ada akun login.
                        </span>
                    @endif
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>{{ $guru->alamat ?? '-' }}</td>
            </tr>

            <tr>
                <td>Status Guru</td>
                <td>
                    @if($guru->is_aktif)
                        <span class="badge badge-success">
                            Aktif
                        </span>
                    @else
                        <span class="badge badge-danger">
                            Tidak Aktif
                        </span>
                    @endif
                </td>
            </tr>
        </table>

        <div class="form-actions">
            <a
                href="{{ route('admin.master-data.guru.edit', $guru) }}"
                class="btn btn-warning">
                Ubah
            </a>

            @if($guru->user)
                <form
                    action="{{ route('admin.master-data.guru.reset-password', $guru) }}"
                    method="POST"
                    style="display:inline;">
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-secondary"
                        onclick="return confirm('Reset password guru menjadi SmkTbb#Guru26?')">
                        Reset Password
                    </button>
                </form>
            @endif

            <a
                href="{{ route('admin.master-data.guru.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection