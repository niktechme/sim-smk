<?php

use App\Http\Controllers\Pkl\ValidationController;
use App\Http\Controllers\PortalOrangTuaController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\StudentBilling\ReceiptController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/tentang', [PublicSiteController::class, 'about'])->name('public.about');
Route::get('/sekolah/{school}', [PublicSiteController::class, 'school'])->name('public.school');
Route::get('/pengumuman', [PublicSiteController::class, 'announcements'])->name('public.announcements');
Route::get('/pengumuman/{announcement}', [PublicSiteController::class, 'announcement'])->name('public.announcement');
Route::get('/lowongan', [PublicSiteController::class, 'vacancies'])->name('public.vacancies');
Route::get('/lowongan/{vacancy}', [PublicSiteController::class, 'vacancy'])->name('public.vacancy');
Route::get('/ppdb', [PublicSiteController::class, 'ppdb'])->name('public.ppdb');

Route::middleware('throttle:10,1')->group(function () {
    Route::get('pkl/validasi/{token}', [ValidationController::class, 'show'])->name('pkl.journals.validate');
    Route::post('pkl/validasi/{token}', [ValidationController::class, 'store'])->name('pkl.journals.validate.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    Route::get('portal-orang-tua', PortalOrangTuaController::class)->name('portal-orang-tua');
    Route::get('keuangan/kuitansi/{payment}', ReceiptController::class)->name('keuangan.kuitansi');
});

require __DIR__.'/settings.php';
