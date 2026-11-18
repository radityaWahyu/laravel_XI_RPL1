<?php

use App\Http\Controllers\HalamanController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {
//     return "Selamat Datang";
// });
// Route::get("/hello", function () {
//     return "Ini adalah halaman hello";
// });

Route::get("/", [HalamanController::class, "halamanPertama"]);
Route::get("/halaman_dua", [HalamanController::class, "halamanKedua"]);


Route::resource('/posts', PostController::class);
