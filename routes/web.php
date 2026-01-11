<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| LANDING & LOGIN (MANUAL)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/', function (Request $request) {
    $username = $request->username;
    $password = $request->password;

    if ($username === 'admin' && $password === 'admin') {
        session([
            'role'     => 'admin',
            'is_admin' => true,
            'user_id'  => 0,
        ]);
        return redirect('/admin');
    }

    return back()->withErrors(['login' => 'Username atau Password salah!']);
})->name('login.proses');

Route::get('/logout', function () {
    session()->forget(['role', 'is_admin', 'user_id']);
    return redirect('/');
})->name('logout');


/*
|--------------------------------------------------------------------------
| PEMOHON (PUBLIK)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\PemohonController as PublicPemohonController;

// Form pengajuan
Route::get('/pengajuan', [PublicPemohonController::class, 'form'])
    ->name('pemohon.form');

Route::post('/pengajuan', [PublicPemohonController::class, 'store'])
    ->name('pemohon.store');

// Bukti antrian + PDF
Route::get('/bukti/{id}', [PublicPemohonController::class, 'bukti'])
    ->name('pemohon.bukti');

Route::get('/bukti/{id}/cetak', [PublicPemohonController::class, 'cetak'])
    ->name('pemohon.cetak');

// Tracking status
Route::get('/tracking/{nomor?}', [PublicPemohonController::class, 'tracking'])
    ->name('pemohon.tracking');


/*
|--------------------------------------------------------------------------
| ADMIN AREA (SESSION MANUAL)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PemohonController as AdminPemohonController;
use App\Http\Controllers\Admin\AntrianController;
use App\Http\Controllers\Admin\KuotaHarianController;

// ================= DASHBOARD =================
Route::get('/admin', function () {
    if (!session('is_admin')) return redirect('/');
    return app(DashboardController::class)->index(request());
})->name('admin.index');


// ================= PEMOHON (ADMIN) =================
Route::get('/admin/pemohon', function () {
    if (!session('is_admin')) return redirect('/');
    return app(AdminPemohonController::class)->index(request());
})->name('admin.pemohon.index');

Route::post('/admin/pemohon', function () {
    if (!session('is_admin')) return redirect('/');
    return app(AdminPemohonController::class)->store(request());
})->name('admin.pemohon.store');

Route::put('/admin/pemohon/{id}', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(AdminPemohonController::class)->update(request(), $id);
})->name('admin.pemohon.update');

Route::delete('/admin/pemohon/{id}', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(AdminPemohonController::class)->destroy($id);
})->name('admin.pemohon.destroy');


// ================= ANTRIAN =================
Route::get('/admin/antrian', function () {
    if (!session('is_admin')) return redirect('/');
    return app(AntrianController::class)->index(request());
})->name('admin.antrian.index');

Route::put('/admin/antrian/{id}/status', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(AntrianController::class)->updateStatus(request(), $id);
})->name('admin.antrian.status');


// ================= KUOTA HARIAN =================
Route::get('/admin/kuota', function () {
    if (!session('is_admin')) return redirect('/');
    return app(KuotaHarianController::class)->index();
})->name('admin.kuota.index');

Route::post('/admin/kuota', function () {
    if (!session('is_admin')) return redirect('/');
    return app(KuotaHarianController::class)->store(request());
})->name('admin.kuota.store');
