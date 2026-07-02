<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pendaftar;

// ==========================
// CONTROLLER PUBLIK
// ==========================
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PengumumanPublikController;

// ==========================
// CONTROLLER ADMIN
// ==========================
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftarController as AdminPendaftarController;
use App\Http\Controllers\Admin\SeleksiController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\HeregistrasiController;

// ==========================
// CONTROLLER TA'ARUF
// ==========================
use App\Http\Controllers\Admin\TaarufController;
use App\Http\Controllers\Admin\TaarufKelompokController;
use App\Http\Controllers\Admin\TaarufPenilaianController;
use App\Http\Controllers\Admin\TaarufRekapController;
use App\Http\Controllers\Admin\TaarufBerkasController;


/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK
|--------------------------------------------------------------------------
| Halaman yang bisa diakses tanpa login.
| Dipakai oleh calon murid / pendaftar.
|--------------------------------------------------------------------------
*/

// Beranda publik + statistik pendaftaran
Route::get('/', function () {
    $totalPendaftar = Pendaftar::count();

    $terverifikasi = Pendaftar::where('status_verifikasi', 'Lengkap')
        ->count();

    $belumDicek = Pendaftar::where(function ($query) {
        $query->whereNull('status_verifikasi')
            ->orWhere('status_verifikasi', 'Belum Diverifikasi')
            ->orWhere('status_verifikasi', 'Belum Dicek');
    })
        ->count();

    $lulusSeleksi = Pendaftar::where('status_seleksi', 'Lulus')
        ->count();

    return view('public.home', compact(
        'totalPendaftar',
        'terverifikasi',
        'belumDicek',
        'lulusSeleksi'
    ));
})->name('home');

// Redirect /login bawaan Laravel ke login admin
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Form pendaftaran SPMB
Route::get('/daftar', [PendaftaranController::class, 'create'])
    ->name('pendaftaran.create');

// Proses simpan pendaftaran
Route::post('/daftar', [PendaftaranController::class, 'store'])
    ->name('pendaftaran.store');

// Halaman sukses setelah daftar
Route::get('/pendaftaran/sukses/{pendaftar}', [PendaftaranController::class, 'success'])
    ->name('pendaftaran.success');

// Halaman cek status
Route::get('/cek-status', [PendaftaranController::class, 'cekStatus'])
    ->name('cek-status');

// Proses cek status
Route::post('/cek-status', [PendaftaranController::class, 'prosesCekStatus'])
    ->name('cek-status.proses');

// Pengumuman publik
Route::get('/pengumuman', [PengumumanPublikController::class, 'index'])
    ->name('pengumuman');


/*
|--------------------------------------------------------------------------
| ROUTE ADMIN PANEL
|--------------------------------------------------------------------------
| Semua route di bawah memakai prefix /admin.
| Contoh: /admin/login, /admin/dashboard, /admin/taaruf.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH ADMIN / PANITIA
    |--------------------------------------------------------------------------
    | Login dan logout untuk user admin dan panitia.
    |--------------------------------------------------------------------------
    */

    // Form login admin/panitia
    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    // Proses login admin/panitia
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');


    /*
    |--------------------------------------------------------------------------
    | ROUTE YANG BUTUH LOGIN
    |--------------------------------------------------------------------------
    | Semua user yang sudah login bisa masuk ke group ini.
    |
    | Pembagian akses:
    | - admin   = semua menu
    | - panitia = hanya menu Ta'aruf
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | TA'ARUF / OSPEK
        |--------------------------------------------------------------------------
        | Bisa diakses admin dan panitia.
        | Panitia hanya boleh mengakses menu ini.
        |--------------------------------------------------------------------------
        */

        // Halaman induk Ta'aruf: Kelompok, Penilaian, Rekap, Berkas
        Route::get('/taaruf', [TaarufController::class, 'index'])
            ->name('taaruf.index');


        /*
        |--------------------------------------------------------------------------
        | TA'ARUF - KELOMPOK
        |--------------------------------------------------------------------------
        | Fitur:
        | - Rekomendasi kelompok
        | - Generate kelompok
        | - Detail kelompok
        | - Edit nama kelompok
        | - Cetak PDF kelompok
        |--------------------------------------------------------------------------
        */

        Route::get('/taaruf/kelompok', [TaarufKelompokController::class, 'index'])
            ->name('taaruf.kelompok.index');

        Route::post('/taaruf/kelompok/generate', [TaarufKelompokController::class, 'generate'])
            ->name('taaruf.kelompok.generate');

        Route::get('/taaruf/kelompok/{kelompok}', [TaarufKelompokController::class, 'show'])
            ->name('taaruf.kelompok.show');

        Route::put('/taaruf/kelompok/{kelompok}', [TaarufKelompokController::class, 'update'])
            ->name('taaruf.kelompok.update');

        Route::get('/taaruf/kelompok/{kelompok}/cetak', [TaarufKelompokController::class, 'cetakPdf'])
            ->name('taaruf.kelompok.cetak');


        /*
        |--------------------------------------------------------------------------
        | TA'ARUF - PENILAIAN
        |--------------------------------------------------------------------------
        | Menu penilaian ta'aruf berdasarkan hari dan aspek.
        | Bisa diakses admin dan panitia.
        |--------------------------------------------------------------------------
        */

        Route::get('/taaruf/penilaian', [TaarufPenilaianController::class, 'index'])
            ->name('taaruf.penilaian.index');

        Route::get('/taaruf/penilaian/{aspek}/kelompok', [TaarufPenilaianController::class, 'pilihKelompok'])
            ->name('taaruf.penilaian.pilih-kelompok');

        Route::get('/taaruf/penilaian/{aspek}/kelompok/{kelompok}/input', [TaarufPenilaianController::class, 'input'])
            ->name('taaruf.penilaian.input');

        Route::post('/taaruf/penilaian/{aspek}/kelompok/{kelompok}/simpan-individu', [TaarufPenilaianController::class, 'simpanIndividu'])
            ->name('taaruf.penilaian.simpan-individu');

        Route::post('/taaruf/penilaian/{aspek}/kelompok/{kelompok}/simpan-kelompok', [TaarufPenilaianController::class, 'simpanKelompok'])
            ->name('taaruf.penilaian.simpan-kelompok');


        /*
        |--------------------------------------------------------------------------
        | TA'ARUF - REKAP
        |--------------------------------------------------------------------------
        | Rekap hasil penilaian ta'aruf:
        | - Total nilai semua peserta
        | - Juara peserta
        | - Kelompok terbaik
        | - Cetak PDF
        |--------------------------------------------------------------------------
        */

        Route::get('/taaruf/rekap', [TaarufRekapController::class, 'index'])
            ->name('taaruf.rekap.index');

        Route::get('/taaruf/rekap/cetak-peserta', [TaarufRekapController::class, 'cetakPeserta'])
            ->name('taaruf.rekap.cetak-peserta');

        Route::get('/taaruf/rekap/cetak-juara', [TaarufRekapController::class, 'cetakJuara'])
            ->name('taaruf.rekap.cetak-juara');

        Route::get('/taaruf/rekap/cetak-kelompok-terbaik', [TaarufRekapController::class, 'cetakKelompokTerbaik'])
            ->name('taaruf.rekap.cetak-kelompok-terbaik');


        /*
        |--------------------------------------------------------------------------
        | TA'ARUF - BERKAS
        |--------------------------------------------------------------------------
        | Tempat upload file kegiatan ta'aruf.
        | Bisa diakses admin dan panitia.
        |--------------------------------------------------------------------------
        */

        Route::get('/taaruf/berkas', [TaarufBerkasController::class, 'index'])
            ->name('taaruf.berkas.index');

        Route::post('/taaruf/berkas', [TaarufBerkasController::class, 'store'])
            ->name('taaruf.berkas.store');

        Route::delete('/taaruf/berkas/{berkas}', [TaarufBerkasController::class, 'destroy'])
            ->name('taaruf.berkas.destroy');


        /*
        |--------------------------------------------------------------------------
        | ROUTE KHUSUS ADMIN
        |--------------------------------------------------------------------------
        | Route di bawah ini hanya boleh diakses role admin.
        | Panitia akan diarahkan kembali ke menu Ta'aruf.
        |
        | Pastikan middleware admin.only sudah dibuat dan didaftarkan.
        |--------------------------------------------------------------------------
        */

        Route::middleware('admin.only')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | DASHBOARD ADMIN
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | DATA PENDAFTAR
            |--------------------------------------------------------------------------
            | Kelola data calon murid:
            | - List pendaftar
            | - Detail pendaftar
            | - Edit pendaftar
            | - Hapus pendaftar
            | - Cetak formulir PDF
            |--------------------------------------------------------------------------
            */

            Route::get('/pendaftar', [AdminPendaftarController::class, 'index'])
                ->name('pendaftar.index');

            Route::get('/pendaftar/{pendaftar}/edit', [AdminPendaftarController::class, 'edit'])
                ->name('pendaftar.edit');

            Route::put('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'update'])
                ->name('pendaftar.update');

            Route::get('/pendaftar/{pendaftar}/cetak-formulir', [AdminPendaftarController::class, 'cetakFormulir'])
                ->name('pendaftar.cetak-formulir');

            Route::get('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'show'])
                ->name('pendaftar.show');

            Route::delete('/pendaftar/{pendaftar}', [AdminPendaftarController::class, 'destroy'])
                ->name('pendaftar.destroy');


            /*
            |--------------------------------------------------------------------------
            | VERIFIKASI BERKAS
            |--------------------------------------------------------------------------
            | Admin memverifikasi dokumen pendaftar:
            | - KK
            | - Foto diri
            | - Akta lahir
            | - Ijazah / SKL
            | - KIP / PKH
            |--------------------------------------------------------------------------
            */

            Route::get('/verifikasi', [AdminPendaftarController::class, 'verifikasiIndex'])
                ->name('verifikasi.index');

            Route::get('/verifikasi/{pendaftar}', [AdminPendaftarController::class, 'verifikasiShow'])
                ->name('verifikasi.show');

            Route::put('/verifikasi/{pendaftar}', [AdminPendaftarController::class, 'verifikasiUpdate'])
                ->name('verifikasi.update');


            /*
            |--------------------------------------------------------------------------
            | SELEKSI PESERTA
            |--------------------------------------------------------------------------
            | Admin input nilai:
            | - Pengetahuan umum
            | - Pengetahuan agama
            | - Tes lisan
            | - Psikotes
            |
            | Sistem menghitung:
            | - Total nilai
            | - Nilai akhir
            | - Status lulus / tidak lulus pembinaan
            |--------------------------------------------------------------------------
            */

            Route::get('/seleksi', [SeleksiController::class, 'index'])
                ->name('seleksi.index');

            Route::get('/seleksi/{pendaftar}/edit', [SeleksiController::class, 'edit'])
                ->name('seleksi.edit');

            Route::put('/seleksi/{pendaftar}', [SeleksiController::class, 'update'])
                ->name('seleksi.update');


            /*
            |--------------------------------------------------------------------------
            | PENGUMUMAN
            |--------------------------------------------------------------------------
            | Admin mengatur:
            | - Publish / tutup pengumuman
            | - Nama panitia penandatangan
            | - Cetak PDF laki-laki
            | - Cetak PDF perempuan
            |--------------------------------------------------------------------------
            */

            Route::get('/pengumuman', [PengumumanController::class, 'index'])
                ->name('pengumuman.index');

            Route::put('/pengumuman', [PengumumanController::class, 'update'])
                ->name('pengumuman.update');

            Route::get('/pengumuman/cetak/{gender}', [PengumumanController::class, 'cetakPdf'])
                ->name('pengumuman.cetak');


            /*
            |--------------------------------------------------------------------------
            | HEREGISTRASI
            |--------------------------------------------------------------------------
            | Admin mengelola peserta yang sudah lulus:
            | - Status heregistrasi
            | - Upload bukti pembayaran
            | - Catatan heregistrasi
            |--------------------------------------------------------------------------
            */

            Route::get('/heregistrasi', [HeregistrasiController::class, 'index'])
                ->name('heregistrasi.index');

            Route::get('/heregistrasi/{pendaftar}/edit', [HeregistrasiController::class, 'edit'])
                ->name('heregistrasi.edit');

            Route::put('/heregistrasi/{pendaftar}', [HeregistrasiController::class, 'update'])
                ->name('heregistrasi.update');
        });


        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        | Bisa digunakan admin dan panitia.
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});
