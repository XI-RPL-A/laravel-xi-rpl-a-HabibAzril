<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
//praktikum 1
// Route::get('/Hi', function () {
//     return "<h1>Hi! Selamat Datang di Website Laravel</h1>";
// });
// Route::get('/index', function () {
//     return "<h1>Index Page</h1>";
// });
// Route::get('/about', function () {
//     return view('about',[
//         'nim' => "25974",
//         'name' => "Azril Ahmad",
//         'kelas' => "RPLA"
//     ]);
// });
// Route::get('/articles/{id}', function ($id) {
//     return '“Ini merupakan halaman artikel dengan id - '.$id;
// });

//praktikum 2
// Route::get('/', [pageController::class, 'index']);
// Route::get('/about', [pageController::class, 'about']);
// Route::get('/articles/{id}', [pageController::class, 'articles']);


//praktikum 3
Route::get('/', [CompanyController::class, 'index']);

Route::prefix('category')->group(function () {
    Route::get('/{siy?}', [CompanyController::class, 'categoryProduct']);
});

Route::get('/news/{siu?}', [CompanyController::class, 'news']);

Route::prefix('program')->group(function () {
    Route::get('/{slug?}', [CompanyController::class, 'program']);
});

Route::get('/about', [CompanyController::class, 'aboutUs']);