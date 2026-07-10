<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\PpdbController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');
Route::get('/profil', [PageController::class, 'show'])->name('profil');
Route::get('/profil/sejarah', [PageController::class, 'sejarah'])->name('profil.sejarah');
Route::get('/profil/visi-misi', [PageController::class, 'visiMisi'])->name('profil.visimisi');
Route::get('/profil/fasilitas', [PageController::class, 'fasilitas'])->name('profil.fasilitas');
Route::get('/profil/fasilitas', [PageController::class, 'fasilitas'])->name('profil.fasilitas');
Route::get('/profil/fasilitas/perpustakaan', [PageController::class, 'fasilitasPerpustakaan'])->name('profil.fasilitas.perpustakaan');
Route::get('/profil/fasilitas/guru', [PageController::class, 'fasilitasGuru'])->name('profil.fasilitas.guru');
Route::get('/profil/fasilitas/beasiswa', [PageController::class, 'fasilitasBeasiswa'])->name('profil.fasilitas.beasiswa');
Route::get('/profil/fasilitas/lab-komputer', [PageController::class, 'fasilitasLab'])->name('profil.fasilitas.lab');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::get('/prestasi', [AchievementController::class, 'index'])->name('prestasi');
Route::get('/kontak', function () { return view('kontak'); })->name('kontak');
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');