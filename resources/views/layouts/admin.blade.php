<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin SASJ' }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        body {
            min-height: 100vh;
        }

        .wrapper {
            display: flex;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 290px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            color: #ffffff;
            padding: 22px 16px;
            overflow-y: auto;
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 999px;
        }

        .brand-box {
            padding: 18px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.18) 0%, rgba(15, 23, 42, 0.28) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            margin-bottom: 22px;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(255,255,255,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .brand-title {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.4px;
        }

        .brand-subtitle {
            margin: 6px 0 0 0;
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.6;
        }

        .brand-divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 12px 0;
        }

        .brand-note {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        .menu-group {
            margin-bottom: 22px;
        }

        .menu-group h3 {
            margin: 0 0 10px 8px;
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 700;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-item,
        .menu-group button {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            text-align: left;
            text-decoration: none;
            color: #e5e7eb;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.04);
            transition: 0.2s ease;
            font-size: 14px;
            border: 1px solid transparent;
            cursor: pointer;
            overflow: hidden;
        }

        .menu-item::before,
        .menu-group button::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 0;
            border-radius: 999px;
            background: #38bdf8;
            transition: 0.2s ease;
        }

        .menu-item:hover,
        .menu-group button:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
            color: #ffffff;
            border-color: rgba(255,255,255,0.05);
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 1) 100%);
            color: #ffffff;
            border-color: rgba(56, 189, 248, 0.18);
            box-shadow: 0 8px 18px rgba(2, 6, 23, 0.28);
        }

        .menu-item.active::before {
            width: 4px;
        }

        .menu-icon {
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #93c5fd;
        }

        .menu-item.active .menu-icon {
            color: #38bdf8;
        }

        .menu-label {
            flex: 1;
            line-height: 1.4;
        }

        .logout-btn {
            background: rgba(220, 38, 38, 0.14) !important;
            color: #fecaca !important;
            border-color: rgba(220, 38, 38, 0.15) !important;
        }

        .logout-btn::before {
            background: #ef4444 !important;
        }

        .logout-btn:hover {
            background: rgba(220, 38, 38, 0.22) !important;
            color: #ffffff !important;
        }

        .content {
            margin-left: 290px;
            width: calc(100% - 290px);
            min-height: 100vh;
            padding: 28px;
        }

        .topbar {
            background: #ffffff;
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            border: 1px solid #e5e7eb;
        }

        .topbar h1 {
            margin: 0 0 6px 0;
            font-size: 30px;
            letter-spacing: -0.4px;
        }

        .topbar p {
            margin: 0;
            color: #6b7280;
            line-height: 1.6;
        }

        .topbar-user {
            text-align: right;
        }

        .topbar-user strong {
            display: block;
            margin-bottom: 4px;
        }

        .topbar-user span {
            font-size: 13px;
            color: #6b7280;
        }

        .card {
            background: #ffffff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .stat-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }

        .stat-card h3 {
            margin: 0;
            font-size: 14px;
            color: #6b7280;
            font-weight: normal;
        }

        .stat-card p {
            margin: 12px 0 0 0;
            font-size: 30px;
            font-weight: bold;
            color: #111827;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            border: 1px solid #fecaca;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        .table th,
        .table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 12px;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        .table th {
            background: #f8fafc;
            color: #374151;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s ease;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-secondary {
            background: #6b7280;
            color: #ffffff;
        }

        .btn-warning {
            background: #f59e0b;
            color: #ffffff;
        }

        .btn-danger {
            background: #dc2626;
            color: #ffffff;
        }

        .btn-success {
            background: #16a34a;
            color: #ffffff;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 14px;
            background: #ffffff;
        }

        .form-group textarea {
            resize: vertical;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .detail-table td:first-child {
            width: 240px;
            font-weight: bold;
            background: #f8fafc;
        }

        .section-note {
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }

        .pagination {
            margin-top: 18px;
        }

        .sidebar-footer-note {
            margin-top: 8px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255,255,255,0.04);
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
            border: 1px solid rgba(255,255,255,0.05);
        }

        @media (max-width: 991px) {
            .wrapper {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 16px;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 16px;
            }

            .topbar {
                padding: 18px;
            }

            .topbar h1 {
                font-size: 24px;
            }

            .topbar-user {
                text-align: left;
                width: 100%;
            }

            .card {
                padding: 18px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .table-wrapper {
                overflow-x: auto;
                width: 100%;
            }

            .table {
                min-width: 700px;
            }

            .detail-table td {
                display: block;
                width: 100%;
            }

            .detail-table td:first-child {
                width: 100%;
            }
        }
    </style>
</head>

<body>
@php
    $routeName = request()->route() ? request()->route()->getName() : '';

    $isActive = function ($patterns) use ($routeName) {
        foreach ((array) $patterns as $pattern) {
            if (str_starts_with($routeName, $pattern)) {
                return true;
            }
        }

        return false;
    };
@endphp

<div class="wrapper">
    <aside class="sidebar">

        <div class="brand-box">
            <div class="brand-top">
                <div class="brand-logo">
                    <img
                        src="{{ asset('images/logo-smk.png') }}"
                        alt="Logo SMK"
                        onerror="this.style.display='none'; this.parentNode.innerHTML='<span style=&quot;font-size:22px;font-weight:800;color:#0f172a;&quot;>S</span>';"
                    >
                </div>

                <div>
                    <h2 class="brand-title">SASJ Admin</h2>
                    <p class="brand-subtitle">Sistem Absensi dan Jurnal Siswa</p>
                </div>
            </div>

            <div class="brand-divider"></div>

            <div class="brand-note">
                SMK Taruna Bakti Baturraden<br>
                Panel administrasi untuk pengelolaan data akademik dan operasional harian.
            </div>
        </div>

        <div class="menu-group">
            <h3>Dashboard</h3>

            <div class="menu-list">
                <a href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ $isActive('admin.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">🏠</span>
                    <span class="menu-label">Beranda Admin</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Master Data</h3>

            <div class="menu-list">
                <a href="{{ route('admin.master-data.tahun-ajaran.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.tahun-ajaran.') ? 'active' : '' }}">
                    <span class="menu-icon">📘</span>
                    <span class="menu-label">Tahun Ajaran</span>
                </a>

                <a href="{{ route('admin.master-data.semester.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.semester.') ? 'active' : '' }}">
                    <span class="menu-icon">🗂️</span>
                    <span class="menu-label">Semester</span>
                </a>

                <a href="{{ route('admin.master-data.kelas.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.kelas.') ? 'active' : '' }}">
                    <span class="menu-icon">🏫</span>
                    <span class="menu-label">Kelas</span>
                </a>

                <a href="{{ route('admin.master-data.guru.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.guru.') ? 'active' : '' }}">
                    <span class="menu-icon">🧑‍🏫</span>
                    <span class="menu-label">Guru</span>
                </a>

                <a href="{{ route('admin.master-data.mata-pelajaran.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.mata-pelajaran.') ? 'active' : '' }}">
                    <span class="menu-icon">📚</span>
                    <span class="menu-label">Mata Pelajaran</span>
                </a>

                <a href="{{ route('admin.master-data.siswa.index') }}"
                    class="menu-item {{ $isActive('admin.master-data.siswa.') ? 'active' : '' }}">
                    <span class="menu-icon">👨‍🎓</span>
                    <span class="menu-label">Siswa</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Periode Akademik</h3>

            <div class="menu-list">
                <a href="{{ route('admin.periode-akademik.periode-aktif.index') }}"
                    class="menu-item {{ $isActive('admin.periode-akademik.periode-aktif.') ? 'active' : '' }}">
                    <span class="menu-icon">🗓️</span>
                    <span class="menu-label">Periode Aktif</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Jadwal</h3>

            <div class="menu-list">
                <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}"
                    class="menu-item {{ $isActive('admin.jadwal.jadwal-pelajaran.') ? 'active' : '' }}">
                    <span class="menu-icon">⏰</span>
                    <span class="menu-label">Jadwal Pelajaran</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Rekap</h3>

            <div class="menu-list">
                <a href="{{ route('admin.rekap.absensi.index') }}"
                    class="menu-item {{ $isActive('admin.rekap.absensi.') ? 'active' : '' }}">
                    <span class="menu-icon">📊</span>
                    <span class="menu-label">Rekap Absensi</span>
                </a>

                <a href="{{ route('admin.rekap.jurnal.index') }}"
                    class="menu-item {{ $isActive('admin.rekap.jurnal.') ? 'active' : '' }}">
                    <span class="menu-icon">📝</span>
                    <span class="menu-label">Rekap Jurnal</span>
                </a>

                <a href="{{ route('admin.rekap.siswa.index') }}"
                    class="menu-item {{ $isActive('admin.rekap.siswa.') ? 'active' : '' }}">
                    <span class="menu-icon">👥</span>
                    <span class="menu-label">Rekap Siswa</span>
                </a>

                <a href="{{ route('admin.rekap.laporan-semester.index') }}"
                    class="menu-item {{ $isActive('admin.rekap.laporan-semester.') ? 'active' : '' }}">
                    <span class="menu-icon">📑</span>
                    <span class="menu-label">Laporan Semester</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Monitoring</h3>

            <div class="menu-list">
                <a href="{{ route('admin.monitoring.jurnal-siswa.index') }}"
                    class="menu-item {{ $isActive('admin.monitoring.jurnal-siswa.') ? 'active' : '' }}">
                    <span class="menu-icon">📡</span>
                    <span class="menu-label">Monitoring Jurnal Siswa</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Manajemen Akademik</h3>

            <div class="menu-list">
                <a href="{{ route('admin.reset-data.index') }}"
                    class="menu-item {{ $isActive('admin.reset-data.') ? 'active' : '' }}">
                    <span class="menu-icon">📂</span>
                    <span class="menu-label">Manajemen Periode</span>
                </a>

                <a href="{{ route('admin.manajemen-akademik.kenaikan-kelas.index') }}"
                    class="menu-item {{ $isActive('admin.manajemen-akademik.kenaikan-kelas.') ? 'active' : '' }}">
                    <span class="menu-icon">⬆️</span>
                    <span class="menu-label">Kenaikan Kelas</span>
                </a>

                <a href="{{ route('admin.manajemen-akademik.kelulusan-siswa.index') }}"
                    class="menu-item {{ $isActive('admin.manajemen-akademik.kelulusan-siswa.') ? 'active' : '' }}">
                    <span class="menu-icon">🎓</span>
                    <span class="menu-label">Kelulusan Siswa</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Portal</h3>

            <div class="menu-list">
                <a href="{{ route('portal.wali-murid.form') }}" class="menu-item">
                    <span class="menu-icon">🔐</span>
                    <span class="menu-label">Portal Wali Murid</span>
                </a>
            </div>
        </div>

        <div class="menu-group">
            <h3>Akun</h3>

            <div class="menu-list">
                <a href="{{ route('admin.profil.index') }}"
                    class="menu-item {{ $isActive('admin.profil.') ? 'active' : '' }}">
                    <span class="menu-icon">👤</span>
                    <span class="menu-label">Profil Admin</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-btn">
                        <span class="menu-icon">🚪</span>
                        <span class="menu-label">Logout</span>
                    </button>
                </form>
            </div>

            <div class="sidebar-footer-note">
                Gunakan menu sesuai modul kerja untuk menjaga data tetap rapi dan mudah dipantau.
            </div>
        </div>

    </aside>

    <main class="content">

        <div class="topbar">
            <div>
                <h1>{{ $title ?? 'Admin SASJ' }}</h1>

                <p>
                    {{ $subtitle ?? 'Panel administrasi untuk mengelola data, periode, jadwal, rekap, monitoring, dan utilitas sistem absensi serta jurnal siswa.' }}
                </p>
            </div>

            <div class="topbar-user">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <span>{{ auth()->user()->email ?? '-' }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>

                <ul style="margin: 10px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>
</div>

</body>
</html>