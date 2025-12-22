<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuranController;

Route::get('/', function() {
    return View('welcome');
});

Route::get('/index', [QuranController::class, 'getSurahs']);
Route::get('/read/{index}', [QuranController::class, 'getSurahDetails']);
