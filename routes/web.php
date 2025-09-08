<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Maincontroller;

Route::get('/index', [MainController::class, 'index'])-> name('index');

Route::get('/reservation', [MainController::class, 'reservation'])-> name('reservations');

Route::get('/categories', [MainController::class, 'categories'])-> name('categories');

Route::get('/propos', [MainController::class, 'propos'])-> name('A_Propos');

Route::get('/location', [MainController::class, 'location'])-> name('location');
//Route::get('/', function () {
    //return view('welcome');
//});
