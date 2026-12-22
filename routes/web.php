<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\DokumenUnduhController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanStudiBuktiController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PrestasiBuktiController;
use App\Http\Controllers\TestimoniController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::get('/pengumuman', PengumumanController::class)->name('pengumuman.index');
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{artikel}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/testimoni', TestimoniController::class)->name('testimoni.index');

Route::middleware(['auth', 'active'])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::get('/dashboard/kesenjangan', Admin\KesenjanganController::class)->name('dashboard.kesenjangan');
        Route::get('/progress-sprint', Admin\ProgressSprintController::class)->name('progress-sprint');
        Route::get('/log-aktivitas', Admin\LogAktivitasController::class)->name('log-aktivitas.index');

        Route::resource('kategori', Admin\KategoriController::class)->except(['create', 'edit']);
        Route::resource('jenjang', Admin\JenjangController::class)->except(['create', 'edit']);
        Route::resource('wilayah', Admin\WilayahController::class)->except(['create', 'edit']);

        Route::resource('profil', Admin\ProfilController::class)->only(['index', 'show']);
        Route::patch('/profil/{profil}/nonaktif', [Admin\ProfilController::class, 'nonaktif'])->name('profil.nonaktif');

        Route::resource('penyedia', Admin\PenyediaController::class)->except(['create', 'edit'])->parameters(['penyedia' => 'penyedia']);
        Route::patch('/penyedia/{penyedia}/status', [Admin\PenyediaController::class, 'toggleStatus'])->name('penyedia.status');
        Route::resource('program', Admin\ProgramController::class)->except(['create', 'edit']);
        Route::post('/program/{program}/duplikat', [Admin\ProgramController::class, 'duplikat'])->name('program.duplikat');
        Route::patch('/program/{program}/status', [Admin\ProgramController::class, 'status'])->name('program.status');
        Route::post('/program/{program}/persyaratan/salin', [Admin\PersyaratanController::class, 'salin'])->name('program.persyaratan.salin');
        Route::resource('program.persyaratan', Admin\PersyaratanController::class)->shallow()->only(['store', 'update', 'destroy']);
        Route::resource('program.tahap', Admin\TahapSeleksiController::class)->shallow()->only(['index', 'store', 'update', 'destroy']);
        Route::get('/program/{program}/peringkat', Admin\PeringkatController::class)->name('program.peringkat');

        Route::resource('pendaftaran', Admin\PendaftaranController::class)->only(['index', 'show']);
        Route::get('/pendaftaran/{pendaftaran}/prestasi', [Admin\PendaftaranController::class, 'prestasi'])->name('pendaftaran.prestasi');
        Route::get('/pendaftaran/{pendaftaran}/esai', [Admin\PendaftaranController::class, 'esai'])->name('pendaftaran.esai');
        Route::patch('/pendaftaran/{pendaftaran}/status', [Admin\PendaftaranController::class, 'status'])->name('pendaftaran.status');
        Route::resource('pendaftaran.penilaian', Admin\PenilaianController::class)->shallow()->only(['index', 'store', 'update', 'destroy']);
        Route::resource('konfigurasi-penilaian', Admin\KonfigurasiPenilaianController::class)->only(['index', 'store']);
        Route::resource('jadwal-wawancara', Admin\JadwalWawancaraController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['jadwal-wawancara' => 'jadwalWawancara']);
        Route::resource('penerima', Admin\PenerimaController::class)->except(['create', 'edit'])->parameters(['penerima' => 'penerima']);
        Route::resource('penerima.pencairan', Admin\PencairanController::class)->shallow()->only(['store', 'update', 'destroy'])->parameters(['penerima' => 'penerima', 'pencairan' => 'pencairan']);
        Route::resource('pengumuman', Admin\PengumumanController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['pengumuman' => 'pengumuman']);
        Route::resource('artikel', Admin\ArtikelController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['artikel' => 'artikel']);
        Route::resource('testimoni', Admin\TestimoniController::class)->only(['index', 'destroy'])->parameters(['testimoni' => 'testimoni']);
        Route::patch('/testimoni/{testimoni}/moderasi', [Admin\TestimoniController::class, 'moderasi'])->name('testimoni.moderasi');
        Route::get('/laporan-studi', [Admin\LaporanStudiController::class, 'index'])->name('laporan-studi.index');
        Route::patch('/laporan-studi/{laporanStudi}/review', [Admin\LaporanStudiController::class, 'review'])->name('laporan-studi.review');
        Route::patch('/dokumen/{dokumen}/verifikasi', [Admin\DokumenController::class, 'verifikasi'])->name('dokumen.verifikasi');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/dashboard', Mahasiswa\DashboardController::class)->name('mahasiswa.dashboard');

        Route::get('/beasiswa', [Mahasiswa\BeasiswaController::class, 'index'])->name('beasiswa.index');
        Route::get('/beasiswa/{program}', [Mahasiswa\BeasiswaController::class, 'show'])->name('beasiswa.show');

        Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
            Route::get('/profil', [Mahasiswa\ProfilController::class, 'show'])->name('profil.show');
            Route::post('/profil', [Mahasiswa\ProfilController::class, 'store'])->name('profil.store');
            Route::put('/profil', [Mahasiswa\ProfilController::class, 'update'])->name('profil.update');
            Route::get('/pencocokan', Mahasiswa\PencocokanController::class)->name('pencocokan');

            Route::resource('riwayat-pendidikan', Mahasiswa\RiwayatPendidikanController::class)
                ->only(['index', 'store', 'update', 'destroy'])
                ->parameters(['riwayat-pendidikan' => 'riwayatPendidikan']);

            Route::resource('prestasi', Mahasiswa\PrestasiController::class)->only(['index', 'store', 'update', 'destroy']);

            Route::resource('pendaftaran', Mahasiswa\PendaftaranController::class)->only(['index', 'store', 'show', 'destroy']);
            Route::post('/pendaftaran/{pendaftaran}/kirim', [Mahasiswa\PendaftaranController::class, 'kirim'])->name('pendaftaran.kirim');
            Route::get('/pendaftaran/{pendaftaran}/hasil', Mahasiswa\HasilSeleksiController::class)->name('pendaftaran.hasil');
            Route::get('/jadwal-wawancara', Mahasiswa\JadwalWawancaraController::class)->name('jadwal-wawancara.index');
            Route::get('/pencairan', Mahasiswa\PencairanController::class)->name('pencairan.index');
            Route::resource('testimoni', Mahasiswa\TestimoniController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['testimoni' => 'testimoni']);
            Route::resource('laporan-studi', Mahasiswa\LaporanStudiController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['laporan-studi' => 'laporanStudi']);
            Route::resource('pendaftaran.dokumen', Mahasiswa\DokumenController::class)->shallow()->only(['store', 'update', 'destroy'])->parameters(['dokumen' => 'dokumen']);
            Route::resource('pendaftaran.esai', Mahasiswa\EsaiController::class)->shallow()->only(['index', 'store', 'update', 'destroy'])->parameters(['esai' => 'esai']);
        });
    });

    Route::get('/prestasi/{prestasi}/bukti', PrestasiBuktiController::class)->name('prestasi.bukti');
    Route::get('/dokumen/{dokumen}/unduh', DokumenUnduhController::class)->name('dokumen.unduh');
    Route::get('/laporan-studi/{laporanStudi}/bukti', LaporanStudiBuktiController::class)->name('laporan-studi.bukti');
});

require __DIR__.'/auth.php';
