<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlbumController;

Route::get('/', function () {
    return redirect('/login');
});

/* AUTH */
Route::get('/login', [AuthController::class,'login'])->name('login');
Route::post('/login', [AuthController::class,'loginProses']);
Route::get('/register', [AuthController::class,'register']);
Route::post('/register', [AuthController::class,'registerProses']);
Route::get('/logout', [AuthController::class,'logout']);

/* DASHBOARD */
Route::get('/dashboard', [DashboardController::class,'index']);

/* ALBUM */
Route::get('/album', [AlbumController::class,'index']);
Route::get('/album/tambah', [AlbumController::class,'create']);
Route::post('/album/store', [AlbumController::class,'store']);

/* GALERI FOTO */
Route::get('/galeri', [FotoController::class,'index']);
Route::get('/foto/tambah/{album_id?}', [FotoController::class,'create']);
Route::post('/foto/store', [FotoController::class,'store'])->name('foto.store');
Route::get('/foto/hapus/{id}', [FotoController::class,'destroy']);

/* FOTO PER ALBUM */
Route::get('/album/{id}/foto', [FotoController::class,'showByAlbum']);

/* KOMENTAR */
Route::post('/komentar/store', [KomentarController::class, 'store']);
Route::get('/komentar/hapus/{id}', [KomentarController::class, 'destroy']);

/* LIKE FOTO */
Route::get('/foto/like/{foto_id}', [LikeController::class,'toggle']);