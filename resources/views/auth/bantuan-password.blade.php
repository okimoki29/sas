<x-guest-layout>
    <div style="
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:24px;
        background:linear-gradient(135deg,#eff6ff 0%,#f8fafc 50%,#e0f2fe 100%);
    ">
        <div style="width:100%; max-width:620px;">
            <div style="
                background:#ffffff;
                border-radius:24px;
                box-shadow:0 22px 50px rgba(15,23,42,0.12);
                border:1px solid #e5e7eb;
                overflow:hidden;
            ">
                <div style="
                    padding:28px 30px;
                    background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);
                    color:#ffffff;
                ">
                    <div style="
                        display:inline-block;
                        margin-bottom:12px;
                        padding:6px 12px;
                        border-radius:999px;
                        background:rgba(255,255,255,0.12);
                        font-size:12px;
                        font-weight:700;
                    ">
                        Bantuan Akun SASJ
                    </div>

                    <h2 style="
                        margin:0 0 8px 0;
                        font-size:30px;
                        font-weight:900;
                        letter-spacing:-0.5px;
                    ">
                        Reset Password
                    </h2>

                    <p style="
                        margin:0;
                        color:#cbd5e1;
                        line-height:1.7;
                        font-size:14px;
                    ">
                        Gunakan halaman ini jika Anda lupa password akun admin atau guru.
                    </p>
                </div>

                <div style="padding:30px;">
                    <div style="
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:18px;
                        padding:20px;
                        margin-bottom:22px;
                    ">
                        <h3 style="
                            margin:0 0 16px 0;
                            color:#0f172a;
                            font-size:20px;
                            font-weight:800;
                        ">
                            Langkah Reset Password
                        </h3>

                        <div style="display:flex; flex-direction:column; gap:14px;">
                            <div style="display:flex; gap:14px;">
                                <div style="
                                    width:34px;
                                    height:34px;
                                    border-radius:50%;
                                    background:#2563eb;
                                    color:#ffffff;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-weight:800;
                                    flex-shrink:0;
                                ">
                                    1
                                </div>
                                <div>
                                    <strong style="color:#0f172a;">Catat email akun</strong>
                                    <p style="margin:4px 0 0; color:#64748b; line-height:1.6; font-size:14px;">
                                        Siapkan email yang biasa digunakan untuk login ke sistem SASJ.
                                    </p>
                                </div>
                            </div>

                            <div style="display:flex; gap:14px;">
                                <div style="
                                    width:34px;
                                    height:34px;
                                    border-radius:50%;
                                    background:#2563eb;
                                    color:#ffffff;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-weight:800;
                                    flex-shrink:0;
                                ">
                                    2
                                </div>
                                <div>
                                    <strong style="color:#0f172a;">Hubungi admin sekolah</strong>
                                    <p style="margin:4px 0 0; color:#64748b; line-height:1.6; font-size:14px;">
                                        Klik tombol WhatsApp di bawah untuk meminta bantuan reset password.
                                    </p>
                                </div>
                            </div>

                            <div style="display:flex; gap:14px;">
                                <div style="
                                    width:34px;
                                    height:34px;
                                    border-radius:50%;
                                    background:#2563eb;
                                    color:#ffffff;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-weight:800;
                                    flex-shrink:0;
                                ">
                                    3
                                </div>
                                <div>
                                    <strong style="color:#0f172a;">Admin melakukan verifikasi</strong>
                                    <p style="margin:4px 0 0; color:#64748b; line-height:1.6; font-size:14px;">
                                        Admin akan memastikan bahwa akun tersebut benar milik pengguna sistem.
                                    </p>
                                </div>
                            </div>

                            <div style="display:flex; gap:14px;">
                                <div style="
                                    width:34px;
                                    height:34px;
                                    border-radius:50%;
                                    background:#16a34a;
                                    color:#ffffff;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-weight:800;
                                    flex-shrink:0;
                                ">
                                    4
                                </div>
                                <div>
                                    <strong style="color:#0f172a;">Login kembali</strong>
                                    <p style="margin:4px 0 0; color:#64748b; line-height:1.6; font-size:14px;">
                                        Setelah mendapatkan password baru, silakan kembali ke halaman login.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="
                        display:grid;
                        grid-template-columns:1fr 1fr;
                        gap:12px;
                    ">
                        <a
    href="https://wa.me/6289625608100?text=Halo%20Admin%2C%20saya%20ingin%20meminta%20bantuan%20reset%20password%20akun%20SASJ.%20Email%20akun%20saya%3A"
    target="_blank"
    style="
        display:block;
        text-align:center;
        padding:13px 16px;
        border-radius:14px;
        background:linear-gradient(135deg,#16a34a,#15803d);
        color:#ffffff;
        text-decoration:none;
        font-size:14px;
        font-weight:800;
        box-shadow:0 12px 24px rgba(22,163,74,0.22);
    "
>
    Hubungi Admin WA
</a>

                        <a
                            href="{{ route('login') }}"
                            style="
                                display:block;
                                text-align:center;
                                padding:13px 16px;
                                border-radius:14px;
                                background:#0f172a;
                                color:#ffffff;
                                text-decoration:none;
                                font-size:14px;
                                font-weight:800;
                            "
                        >
                            Kembali ke Login
                        </a>
                    </div>

                    <p style="
                        margin:18px 0 0;
                        color:#94a3b8;
                        font-size:12px;
                        line-height:1.7;
                        text-align:center;
                    ">
                        Catatan: fitur ini hanya membantu proses reset password. Perubahan password tetap dilakukan oleh admin sekolah.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>