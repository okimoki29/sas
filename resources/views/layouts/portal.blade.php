<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Wali Murid SASJ' }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 55%, #e2e8f0 100%);
        }

        .page-shell {
            min-height: 100vh;
            padding: 16px;
        }

        .page-wrapper {
            width: 100%;
            max-width: none;
            margin: 0;
            min-height: calc(100vh - 32px);
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            border-radius: 24px;
            box-shadow: 0 22px 50px rgba(15, 23, 42, 0.08);
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 62px;
            height: 62px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-title {
            font-size: 30px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.6;
        }

        .topbar-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero {
            margin-top: 22px;
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            border-radius: 24px;
            padding: 28px 30px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.10);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at top right, rgba(250, 204, 21, 0.13), transparent 28%),
                radial-gradient(circle at bottom left, rgba(59, 130, 246, 0.16), transparent 30%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 1000px;
        }

        .hero-badge {
            display: inline-block;
            margin-bottom: 14px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .hero h1 {
            margin: 0 0 10px 0;
            font-size: 38px;
            line-height: 1.12;
            font-weight: 900;
            letter-spacing: -0.8px;
        }

        .hero p {
            margin: 0;
            max-width: 980px;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            font-size: 15px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 22px;
            margin-top: 22px;
            align-items: start;
            flex: 1;
        }

        .side-info {
            display: flex;
            flex-direction: column;
            gap: 18px;
            position: sticky;
            top: 16px;
        }

        .info-card-dark {
            background: linear-gradient(145deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            border-radius: 22px;
            padding: 22px 20px;
            box-shadow: 0 18px 38px rgba(30, 64, 175, 0.18);
        }

        .info-card-dark h3 {
            margin: 0 0 12px 0;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.4px;
        }

        .info-card-dark p,
        .info-card-dark li {
            color: rgba(255,255,255,0.86);
            font-size: 13px;
            line-height: 1.8;
        }

        .info-card-dark ul {
            margin: 0;
            padding-left: 18px;
        }

        .info-card-light {
            background: #ffffff;
            border-radius: 22px;
            padding: 20px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
            border: 1px solid #dbe3ee;
        }

        .info-mini-badge {
            display: inline-block;
            margin-bottom: 10px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
        }

        .info-card-light h3 {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.4px;
        }

        .info-card-light p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .main-content {
            min-width: 0;
        }

        .card {
            background: #ffffff;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
            border: 1px solid #dbe3ee;
            margin-bottom: 18px;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.4px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 14px;
            margin-top: 20px;
            margin-bottom: 0;
            border: 1px solid #fecaca;
            line-height: 1.7;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 14px;
            color: #1f2937;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            font-size: 14px;
            background: #f8fafc;
            color: #0f172a;
            outline: none;
        }

        .form-group textarea {
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 12px 16px;
            border-radius: 14px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn:hover {
            opacity: 0.94;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.16);
        }

        .btn-secondary {
            background: #64748b;
            color: #ffffff;
        }

        .btn-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: #ffffff;
        }

        .actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            line-height: 1.6;
        }

        .detail-table td:first-child {
            width: 210px;
            font-weight: 700;
            background: #f8fafc;
            color: #0f172a;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }

        .table th,
        .table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
            line-height: 1.6;
        }

        .table th {
            background: #f8fafc;
            color: #374151;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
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

        .chart-box {
            position: relative;
            width: 100%;
            min-height: 280px;
        }

        .chart-box.chart-small {
            min-height: 240px;
        }

        .chart-box.chart-compact {
            min-height: 240px;
        }

        .chart-box.chart-mini {
            min-height: 210px;
        }

        .footer {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 991px) {
            .page-shell {
                padding: 12px;
            }

            .page-wrapper {
                padding: 18px 16px;
                min-height: auto;
                border-radius: 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .side-info {
                position: static;
            }

            .hero {
                padding: 24px 20px;
            }

            .hero h1 {
                font-size: 32px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="page-shell">
    <div class="page-wrapper">
        <div class="topbar">
            <div class="brand">
                <div class="brand-logo">
                    <img
                        src="{{ asset('images/logo-smk.png') }}"
                        alt="Logo SMK"
                        onerror="this.style.display='none'; this.parentNode.innerHTML='<span style=&quot;font-size:22px;font-weight:800;color:#0f172a;&quot;>S</span>';"
                    >
                </div>

                <div>
                    <div class="brand-title">SASJ</div>
                    <div class="brand-subtitle">
                        Sistem Absensi dan Jurnal Siswa<br>
                        SMK Taruna Bakti Baturraden
                    </div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ route('login') }}" class="btn btn-primary">Login Internal</a>
            </div>
        </div>

        <div class="hero">
            <div class="hero-content">
                <div class="hero-badge">Portal Akses Wali Murid</div>
                <h1>{{ $title ?? 'Portal Wali Murid SASJ' }}</h1>
                <p>
                    {{ $subtitle ?? 'Portal wali murid digunakan untuk melihat riwayat kehadiran siswa secara mandiri menggunakan NIS dan token akses tanpa perlu login internal.' }}
                </p>
            </div>
        </div>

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

        <div class="content-grid">
            <div class="side-info">
                <div class="info-card-dark">
                    <h3>Petunjuk Singkat</h3>
                    <ul>
                        <li>Masukkan NIS siswa sesuai data sekolah.</li>
                        <li>Masukkan token akses yang diberikan sekolah.</li>
                        <li>Tekan tombol proses untuk melihat data absensi.</li>
                        <li>Hubungi pihak sekolah jika data akses tidak sesuai.</li>
                    </ul>
                </div>

                <div class="info-card-light">
                    <div class="info-mini-badge">Informasi Portal</div>
                    <h3>Akses Mudah</h3>
                    <p>
                        Portal ini disediakan agar wali murid dapat memantau informasi absensi siswa
                        dengan lebih cepat, mandiri, dan terarah tanpa harus menggunakan akun internal sekolah.
                    </p>
                </div>
            </div>

            <div class="main-content">
                @yield('content')
            </div>
        </div>

        <div class="footer">
            <div>© 2026 SASJ - SMK Taruna Bakti Baturraden</div>
            <div>Portal Wali Murid Sistem Absensi dan Jurnal Siswa</div>
        </div>
    </div>
</div>
</body>
</html>