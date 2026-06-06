<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SecureFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/ormawa', [PublicController::class, 'ormawa'])->name('ormawa');
Route::get('/ormawa/{slug}', [PublicController::class, 'detailOrmawa'])->name('ormawa.detail');
Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('berita.detail');
Route::get('/kalender', [PublicController::class, 'kalender'])->name('kalender');
Route::get('/aspirasi', [PublicController::class, 'aspirasi'])->name('aspirasi');
Route::post('/aspirasi', [PublicController::class, 'storeAspirasi'])->middleware('throttle:3,1')->name('aspirasi.store');
Route::get('/arsip', [PublicController::class, 'arsip'])->name('arsip');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PublicController::class, 'storeKontak'])->middleware('throttle:3,1')->name('kontak.store');

Route::get('/storage/{area}/{path}', [SecureFileController::class, 'show'])
    ->where('area', 'proposal|rab|lpj|bukti')
    ->where('path', '.*')
    ->middleware('secure.file')
    ->name('secure-file.show');

Route::middleware(['auth'])->prefix('export')->group(function (): void {
    Route::get('/ormawa/excel', [ExportController::class, 'exportOrmawaExcel'])->name('export.ormawa.excel');
    Route::get('/program-kerja/pdf', [ExportController::class, 'exportProgramKerjaPdf'])->name('export.program-kerja.pdf');
    Route::get('/rekap/excel', [ExportController::class, 'exportRekapExcel'])->name('export.rekap.excel');
    Route::get('/proposal/excel', [ExportController::class, 'exportProposalExcel'])
        ->middleware('can:export-proposals')
        ->name('export.proposal.excel');
    Route::get('/proposal/pdf', [ExportController::class, 'exportProposalPdf'])
        ->middleware('can:export-proposals')
        ->name('export.proposal.pdf');
});
