<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index']);
Route::get('/student/{id}', [StudentController::class, 'show']);
Route::get('/delete/{id}', [StudentController::class, 'delete']);

Route::get('/add', [StudentController::class, 'create']);
Route::post('/add-student', [StudentController::class, 'store']);

Route::get('/edit/{id}', [StudentController::class, 'edit']);
Route::post('/edit-student/{id}', [StudentController::class, 'update']);