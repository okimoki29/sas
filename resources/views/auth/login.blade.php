<x-guest-layout>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
        }

        .login-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 55%, #e2e8f0 100%);
            padding: 8px;
            color: #1f2937;
        }

        .login-wrapper {
            width: 100%;
            max-width: calc(100vw - 16px);
            margin: 0 auto;
            min-height: calc(100vh - 16px);
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            border-radius: 28px;
            box-shadow: 0 22px 50px rgba(15, 23, 42, 0.08);
            padding: 22px 22px 18px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 16px;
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

        .btn-link {
            display: inline-block;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 14px;
            background: #0f172a;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid #0f172a;
            text-align: center;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.9fr;
            gap: 24px;
            align-items: stretch;
            flex: 1;
            padding-top: 20px;
        }

        .hero-panel {
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
            border-radius: 26px;
            padding: 34px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 720px;
            position: relative;
            overflow: hidden;
        }

        .hero-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at top right, rgba(250, 204, 21, 0.13), transparent 28%),
                radial-gradient(circle at bottom left, rgba(59, 130, 246, 0.16), transparent 30%);
            pointer-events: none;
        }

        .hero-content,
        .hero-features {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-block;
            margin-bottom: 18px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.08);
        }

        .hero-title {
            margin: 0 0 18px 0;
            font-size: 68px;
            line-height: 1.03;
            font-weight: 900;
            letter-spacing: -1.6px;
            max-width: 940px;
        }

        .hero-title span {
            color: #facc15;
        }

        .hero-desc {
            margin: 0 0 22px 0;
            max-width: 920px;
            color: rgba(255,255,255,0.84);
            font-size: 18px;
            line-height: 1.9;
        }

        .hero-image-box {
            margin-bottom: 26px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 14px;
            backdrop-filter: blur(2px);
        }

        .hero-image {
            width: 100%;
            height: 300px;
            border-radius: 18px;
            overflow: hidden;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .feature-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 22px;
            padding: 22px 18px;
            min-height: 170px;
        }

        .feature-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .feature-desc {
            font-size: 14px;
            line-height: 1.85;
            color: rgba(255,255,255,0.82);
        }

        .right-panel {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-height: 720px;
        }

        .login-card,
        .info-card {
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
            border: 1px solid #dbe3ee;
            overflow: hidden;
        }

        .login-card-header {
            padding: 24px 24px 18px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #e5e7eb;
        }

        .mini-badge {
            display: inline-block;
            margin-bottom: 10px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .login-title {
            margin: 0 0 8px 0;
            font-size: 36px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.6px;
        }

        .login-desc {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.75;
        }

        .login-card-body {
            padding: 24px;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px;
            line-height: 1.7;
            border: 1px solid #fecaca;
        }

        .alert-error ul {
            margin: 8px 0 0 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #1f2937;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            font-size: 16px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 14px;
        }

        .forgot-link {
            font-size: 14px;
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 700;
        }

        .btn-submit {
            width: 100%;
            padding: 15px 16px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.18);
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            flex: 1;
        }

        .info-card {
            border-radius: 24px;
            padding: 22px 20px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
        }

        .badge-green {
            background: #dcfce7;
            color: #166534;
        }

        .badge-yellow {
            background: #fef3c7;
            color: #92400e;
        }

        .info-title {
            font-size: 26px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 8px;
            letter-spacing: -0.4px;
        }

        .info-text {
            margin: 0 0 16px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.85;
        }

        .btn-green {
            display: inline-block;
            width: 100%;
            text-align: center;
            padding: 13px 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
        }

        .footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 1200px) {
            .hero-title {
                font-size: 52px;
            }

            .hero-desc {
                font-size: 16px;
            }

            .hero-panel,
            .right-panel {
                min-height: auto;
            }

            .hero-features {
                grid-template-columns: 1fr;
            }

            .feature-card {
                min-height: auto;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 991px) {
            .main-grid {
                grid-template-columns: 1fr;
            }

            .hero-panel {
                min-height: auto;
                padding: 28px;
            }

            .hero-title {
                font-size: 42px;
            }

            .hero-image {
                height: 240px;
            }

            .right-panel {
                min-height: auto;
            }
        }

        @media (max-width: 640px) {
            .login-page {
                padding: 0;
            }

            .login-wrapper {
                max-width: 100%;
                min-height: 100vh;
                border-radius: 0;
                border-left: none;
                border-right: none;
                padding: 14px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .brand {
                width: 100%;
                gap: 10px;
            }

            .brand-logo {
                width: 50px;
                height: 50px;
                border-radius: 14px;
            }

            .brand-logo img {
                width: 38px;
                height: 38px;
            }

            .brand-title {
                font-size: 24px;
            }

            .brand-subtitle {
                font-size: 12px;
                line-height: 1.5;
            }

            .topbar-actions {
                width: 100%;
            }

            .topbar-actions .btn-link {
                width: 100%;
                padding: 12px 14px;
            }

            .main-grid {
                padding-top: 14px;
                gap: 16px;
            }

            .hero-panel {
                padding: 20px 16px;
                border-radius: 20px;
            }

            .hero-badge {
                margin-bottom: 12px;
            }

            .hero-title {
                font-size: 30px;
                line-height: 1.15;
                letter-spacing: -0.7px;
                margin-bottom: 12px;
            }

            .hero-desc {
                font-size: 13px;
                line-height: 1.75;
                margin-bottom: 0;
            }

            .hero-image-box {
                display: none;
            }

            .hero-features {
                display: none;
            }

            .login-card,
            .info-card {
                border-radius: 20px;
            }

            .login-card-header {
                padding: 20px 16px 16px;
            }

            .login-title {
                font-size: 28px;
            }

            .login-desc {
                font-size: 13px;
            }

            .login-card-body {
                padding: 16px;
            }

            .form-row {
                align-items: flex-start;
                gap: 10px;
            }

            .remember-label,
            .forgot-link {
                font-size: 13px;
            }

            .btn-submit {
                min-height: 48px;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .info-card {
                padding: 18px 16px;
            }

            .info-title {
                font-size: 22px;
            }

            .info-text {
                font-size: 13px;
            }

            .footer {
                font-size: 12px;
                line-height: 1.6;
            }
        }
    </style>

    <div class="login-page">
        <div class="login-wrapper">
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
                    <a href="{{ route('portal.wali-murid.form') }}" class="btn-link">
                        Portal Wali Murid
                    </a>
                </div>
            </div>

            <div class="main-grid">
                <div class="hero-panel">
                    <div class="hero-content">
                        <div class="hero-badge">
                            Akses Sistem Sekolah
                        </div>

                        <h1 class="hero-title">
                            Sistem yang
                            <span>Rapi</span>,
                            Mudah Dipakai,
                            dan Jelas Dipantau
                        </h1>

                        <p class="hero-desc">
                            SASJ membantu sekolah mengelola absensi masuk, absensi keluar,
                            jurnal mengajar, dan pemantauan aktivitas harian dalam satu sistem
                            yang tertata untuk admin, guru, dan wali murid.
                        </p>

                        <div class="hero-image-box">
                            <div class="hero-image">
                                <img
                                    src="{{ asset('images/hero-sasj.png') }}"
                                    alt="Ilustrasi Sistem SASJ"
                                    onerror="this.style.display='none'; this.parentNode.innerHTML='<div style=&quot;padding:24px;text-align:center;color:rgba(255,255,255,0.72);font-size:14px;line-height:1.8;&quot;>Tambahkan gambar di <strong>public/images/hero-sasj.png</strong><br>agar area ilustrasi tampil sesuai desain.</div>';"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="hero-features">
                        <div class="feature-card">
                            <div class="feature-title">Absensi</div>
                            <div class="feature-desc">
                                Pencatatan kehadiran siswa dari awal sampai akhir kegiatan belajar.
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-title">Jurnal</div>
                            <div class="feature-desc">
                                Dokumentasi materi dan kegiatan pembelajaran berdasarkan jadwal aktif.
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-title">Monitoring</div>
                            <div class="feature-desc">
                                Pemantauan data harian melalui dashboard admin dan akses wali murid.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="right-panel">
                    <div class="login-card">
                        <div class="login-card-header">
                            <div class="mini-badge">
                                Login Internal
                            </div>

                            <h2 class="login-title">
                                Masuk ke SASJ
                            </h2>

                            <p class="login-desc">
                                Digunakan oleh admin dan guru untuk mengakses sistem absensi dan jurnal sekolah.
                            </p>
                        </div>

                        <div class="login-card-body">
                            <x-auth-session-status class="mb-4" :status="session('status')" />

                            @if ($errors->any())
                                <div class="alert-error">
                                    <strong>Terjadi kesalahan:</strong>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        Email
                                    </label>

                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="Masukkan email akun"
                                        class="form-input"
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="password" class="form-label">
                                        Password
                                    </label>

                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                        class="form-input"
                                    >
                                </div>

                                <div class="form-row">
                                    <label for="remember_me" class="remember-label">
                                        <input id="remember_me" type="checkbox" name="remember">
                                        <span>Ingat saya</span>
                                    </label>

                                    <a href="{{ route('password.help') }}" class="forgot-link">
                                        Lupa password?
                                    </a>
                                </div>

                                <button type="submit" class="btn-submit">
                                    Login ke Sistem
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bottom-grid">
                        <div class="info-card">
                            <div class="mini-badge badge-green">
                                Akses Wali Murid
                            </div>

                            <div class="info-title">
                                Portal Wali Murid
                            </div>

                            <p class="info-text">
                                Digunakan untuk melihat informasi absensi siswa menggunakan NIS dan token akses.
                            </p>

                            <a href="{{ route('portal.wali-murid.form') }}" class="btn-green">
                                Masuk ke Portal
                            </a>
                        </div>

                        <div class="info-card">
                            <div class="mini-badge badge-yellow">
                                Informasi Sistem
                            </div>

                            <div class="info-title">
                                Alur Singkat
                            </div>

                            <div class="info-text">
                                • Guru mengisi absensi masuk.<br>
                                • Guru menginput jurnal mengajar.<br>
                                • Guru terakhir mengisi absensi keluar.<br>
                                • Admin memantau data melalui dashboard.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div>© 2026 SASJ - SMK Taruna Bakti Baturraden</div>
                <div>Sistem Absensi dan Jurnal Siswa Berbasis Web</div>
            </div>
        </div>
    </div>
</x-guest-layout>