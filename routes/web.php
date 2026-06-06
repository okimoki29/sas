<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Jadwal\JadwalPelajaranController;
use App\Http\Controllers\Admin\KenaikanKelasController;
use App\Http\Controllers\Admin\KelulusanSiswaController;
use App\Http\Controllers\Admin\MasterData\GuruController;
use App\Http\Controllers\Admin\MasterData\KelasController;
use App\Http\Controllers\Admin\MasterData\MataPelajaranController;
use App\Http\Controllers\Admin\MasterData\SemesterController;
use App\Http\Controllers\Admin\MasterData\SiswaController;
use App\Http\Controllers\Admin\MasterData\TahunAjaranController;
use App\Http\Controllers\Admin\Monitoring\MonitoringJurnalSiswaController;
use App\Http\Controllers\Admin\PeriodeAkademik\PeriodeAktifController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Admin\Rekap\LaporanSemesterController;
use App\Http\Controllers\Admin\Rekap\RekapAbsensiController;
use App\Http\Controllers\Admin\Rekap\RekapJurnalController;
use App\Http\Controllers\Admin\Rekap\RekapSiswaController;
use App\Http\Controllers\Admin\ResetDataOperasionalController;
use App\Http\Controllers\Guru\Absensi\AbsensiKeluarController;
use App\Http\Controllers\Guru\Absensi\AbsensiMasukController;
use App\Http\Controllers\Guru\Jurnal\JurnalMengajarController;
use App\Http\Controllers\Portal\WaliMuridController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/bantuan-password', function () {
    return view('auth.bantuan-password');
})->name('password.help');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('profil', [ProfilAdminController::class, 'index'])
            ->name('profil.index');

        Route::put('profil', [ProfilAdminController::class, 'updateProfil'])
            ->name('profil.update');

        Route::put('profil/password', [ProfilAdminController::class, 'updatePassword'])
            ->name('profil.password');

        Route::prefix('master-data')
            ->name('master-data.')
            ->group(function () {
                Route::post('siswa/{siswa}/generate-akses', [SiswaController::class, 'generateAkses'])
                    ->name('siswa.generate-akses');

                Route::post('siswa/{siswa}/reset-token', [SiswaController::class, 'resetToken'])
                    ->name('siswa.reset-token');

                Route::post('guru/{guru}/reset-password', [GuruController::class, 'resetPassword'])
                    ->name('guru.reset-password');

                Route::resource('tahun-ajaran', TahunAjaranController::class);
                Route::resource('semester', SemesterController::class);
                Route::resource('kelas', KelasController::class);
                Route::resource('guru', GuruController::class);
                Route::resource('mata-pelajaran', MataPelajaranController::class);
                Route::resource('siswa', SiswaController::class);
            });

        Route::prefix('periode-akademik')
            ->name('periode-akademik.')
            ->group(function () {
                Route::get('periode-aktif', [PeriodeAktifController::class, 'index'])
                    ->name('periode-aktif.index');

                Route::put('periode-aktif', [PeriodeAktifController::class, 'update'])
                    ->name('periode-aktif.update');
            });

        Route::prefix('jadwal')
            ->name('jadwal.')
            ->group(function () {
                Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
            });

        Route::prefix('rekap')
            ->name('rekap.')
            ->group(function () {
                Route::get('absensi', [RekapAbsensiController::class, 'index'])
                    ->name('absensi.index');

                Route::get('absensi/cetak', [RekapAbsensiController::class, 'cetak'])
                    ->name('absensi.cetak');

                Route::get('absensi/{absensiHarian}', [RekapAbsensiController::class, 'show'])
                    ->name('absensi.show');

                Route::get('jurnal', [RekapJurnalController::class, 'index'])
                    ->name('jurnal.index');

                Route::get('jurnal/{jurnalMengajar}', [RekapJurnalController::class, 'show'])
                    ->name('jurnal.show');

                Route::get('siswa', [RekapSiswaController::class, 'index'])
                    ->name('siswa.index');

                Route::get('siswa/pdf', [RekapSiswaController::class, 'exportPdf'])
                    ->name('siswa.pdf');

                Route::get('laporan-semester', [LaporanSemesterController::class, 'index'])
                    ->name('laporan-semester.index');

                Route::get('laporan-semester/absensi', [LaporanSemesterController::class, 'cetakAbsensi'])
                    ->name('laporan-semester.absensi');

                Route::get('laporan-semester/jurnal', [LaporanSemesterController::class, 'cetakJurnal'])
                    ->name('laporan-semester.jurnal');
            });

        Route::prefix('monitoring')
            ->name('monitoring.')
            ->group(function () {
                Route::get('jurnal-siswa', [MonitoringJurnalSiswaController::class, 'index'])
                    ->name('jurnal-siswa.index');
            });

        Route::prefix('manajemen-akademik')
            ->name('manajemen-akademik.')
            ->group(function () {
                Route::get('kenaikan-kelas', [KenaikanKelasController::class, 'index'])
                    ->name('kenaikan-kelas.index');

                Route::post('kenaikan-kelas', [KenaikanKelasController::class, 'proses'])
                    ->name('kenaikan-kelas.proses');

                Route::get('kelulusan-siswa', [KelulusanSiswaController::class, 'index'])
                    ->name('kelulusan-siswa.index');

                Route::post('kelulusan-siswa', [KelulusanSiswaController::class, 'proses'])
                    ->name('kelulusan-siswa.proses');
            });

        Route::prefix('reset-data')
            ->name('reset-data.')
            ->group(function () {
                Route::get('/', [ResetDataOperasionalController::class, 'index'])
                    ->name('index');

                Route::post('/', [ResetDataOperasionalController::class, 'reset'])
                    ->name('process');
            });
    });

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('guru.absensi.absensi-masuk.index');
        })->name('dashboard');

        Route::prefix('absensi')
            ->name('absensi.')
            ->group(function () {
                Route::get('absensi-masuk', [AbsensiMasukController::class, 'index'])
                    ->name('absensi-masuk.index');

                Route::post('absensi-masuk', [AbsensiMasukController::class, 'store'])
                    ->name('absensi-masuk.store');

                Route::get('absensi-masuk/{absensiHarian}', [AbsensiMasukController::class, 'show'])
                    ->name('absensi-masuk.show');

                Route::get('absensi-keluar', [AbsensiKeluarController::class, 'index'])
                    ->name('absensi-keluar.index');

                Route::post('absensi-keluar', [AbsensiKeluarController::class, 'store'])
                    ->name('absensi-keluar.store');

                Route::get('absensi-keluar/{absensiHarian}', [AbsensiKeluarController::class, 'show'])
                    ->name('absensi-keluar.show');
            });

        Route::prefix('jurnal')
            ->name('jurnal.')
            ->group(function () {
                Route::get('jurnal-mengajar', [JurnalMengajarController::class, 'index'])
                    ->name('jurnal-mengajar.index');

                Route::post('jurnal-mengajar', [JurnalMengajarController::class, 'store'])
                    ->name('jurnal-mengajar.store');

                Route::get('jurnal-mengajar/{jurnalMengajar}', [JurnalMengajarController::class, 'show'])
                    ->name('jurnal-mengajar.show');
            });
    });

Route::prefix('portal')
    ->name('portal.')
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('portal.wali-murid.form');
        })->name('index');

        Route::get('wali-murid', [WaliMuridController::class, 'form'])
            ->name('wali-murid.form');

        Route::post('wali-murid', [WaliMuridController::class, 'hasil'])
            ->name('wali-murid.hasil');
    });

require __DIR__ . '/auth.php';