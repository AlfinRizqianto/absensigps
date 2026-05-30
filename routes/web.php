<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KonfigurasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::middleware(['guest:karyawan'])->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/proseslogin', [AuthController::class, 'proseslogin']);
});

// panel Admin
Route::middleware(['guest:user'])->group(function () {
    Route::get('/panel', function () {
        return view('auth.loginadmin');
    })->name('loginadmin');

    Route::post('/prosesloginadmin', [AuthController::class, 'prosesloginadmin'])->name('prosesloginadmin');
});

Route::middleware(['auth:karyawan'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/proseslogout', [AuthController::class, 'proseslogout']);

    //absensi
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');

    //edit profile
    Route::get('/editprofile', [AbsensiController::class, 'editprofile'])->name('absensi.editprofile');
    Route::post('/presensi/{nik}/updateprofile', [AbsensiController::class, 'updateprofile']);

    //Histori
    Route::get('/presensi/histori', [AbsensiController::class, 'histori'])->name('absensi.histori');
    Route::post('/gethistori', [AbsensiController::class, 'gethistori'])->name('absensi.gethistori');

    //izin
    Route::get('/presensi/izin', [AbsensiController::class, 'izin'])->name('absensi.izin');
    Route::get('/presensi/buatizin', [AbsensiController::class, 'buatizin'])->name('absensi.buatizin');
    Route::post('/presensi/storeizin', [AbsensiController::class, 'storeizin'])->name('absensi.storeizin');
    Route::get('/presensi/cekpengajuanizin', [AbsensiController::class, 'cekpengajuanizin'])->name('cekpengajuanizin');
});

Route::middleware(['auth:user'])->group(function () {
    Route::get('/proseslogoutadmin', [AuthController::class, 'proseslogoutadmin']);
    Route::get('/panel/dashboardadmin', [DashboardController::class, 'dashboardadmin'])->name('dashboardadmin');

    // karyawan
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::post('/karyawan/store', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::post('/karyawan/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::post('/karyawan/{nik}/update', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::post('/karyawan/{nik}/delete', [KaryawanController::class, 'delete'])->name('karyawan.delete');

    // Departemen
    Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');
    Route::post('/departemen/store', [DepartemenController::class, 'store'])->name('departemen.store');
    Route::post('/departemen/edit', [DepartemenController::class, 'edit'])->name('departemen.edit');
    Route::post('/departemen/{kode_dept}/update', [DepartemenController::class, 'update'])->name('departemen.update');
    Route::post('/departemen/{kode_dept}/delete', [DepartemenController::class, 'delete'])->name('departemen.delete');

    //Monitoring
    Route::get('/presensi/monitoring', [AbsensiController::class, 'minotoring'])->name('presensi.monitoring');
    Route::post('/getpresensi', [AbsensiController::class, 'getpresensi'])->name('getpresensi');
    Route::post('/tampilkanpeta', [AbsensiController::class, 'tampilkanpeta'])->name('tampilkanpeta');
    Route::get('/presensi/laporan', [AbsensiController::class, 'laporan'])->name('laporan');
    Route::post('/presensi/cetaklaporan', [AbsensiController::class, 'cetaklaporan'])->name('cetaklaporan');
    Route::get('/presensi/rekap', [AbsensiController::class, 'rekap'])->name('rekap');
    Route::post('/presensi/cetakrekap', [AbsensiController::class, 'cetakrekap'])->name('cetakrekap');
    Route::get('/presensi/izinsakit', [AbsensiController::class, 'izinsakit'])->name('izinsakit');
    Route::post('/presensi/approvedizinsakit', [AbsensiController::class, 'approvedizinsakit'])->name('approved.izinsakit');
    Route::get('/presensi/{id}/batalkanizinsakit', [AbsensiController::class, 'batalkanizinsakit'])->name('batalkanizinsakit');



    //konfigurasi
    Route::get('/konfigurasi/lokasikantor', [KonfigurasiController::class, 'lokasikantor'])->name('lokasikantor');
    Route::post('/konfigurasi/updatelokasikantor', [KonfigurasiController::class, 'updatelokasikantor'])->name('update.lokasikantor');
});
