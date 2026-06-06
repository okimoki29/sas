@extends('layouts.admin')

@section('content')

@php
    $title = 'Profil Admin';
    $subtitle = 'Kelola informasi akun dan keamanan login admin.';
@endphp

<div class="grid">

    <div class="card">

        <h2>Informasi Profil</h2>

        <form action="{{ route('admin.profil.update') }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Admin</label>

                <input type="text"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Email Login</label>

                <input type="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    required>
            </div>

            <div class="form-actions">

                <button type="submit"
                    class="btn btn-primary">
                    Simpan Profil
                </button>

            </div>

        </form>

    </div>

    <div class="card">

        <h2>Ubah Password</h2>

        <form action="{{ route('admin.profil.password') }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Password Lama</label>

                <input type="password"
                    name="password_lama"
                    required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>

                <input type="password"
                    name="password_baru"
                    required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>

                <input type="password"
                    name="password_baru_confirmation"
                    required>
            </div>

            <div class="form-actions">

                <button type="submit"
                    class="btn btn-warning">
                    Update Password
                </button>

            </div>

        </form>

    </div>

</div>

@endsection