<?php


use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () =>view ('home'));
Route::get('/tentang', fn () =>view ('tentang'));
Route::get('/berita', fn () =>view ('berita'));
Route::get('/galeri', fn () =>view ('galeri'));
Route::get('/kontak', fn () =>view ('kontak'));
Route::post('/kontak', [App\Http\Controllers\KontakControllers::class, 'kirim']);

