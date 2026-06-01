<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/museums');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth']], function () {
    Route::resource('museums', MuseumController::class);
    Route::resource('exhibitions', ExhibitionController::class);
});
