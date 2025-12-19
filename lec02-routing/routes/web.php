<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/services', function () {
    return view('service');
});

Route::get('/contact', function () {
    return view('contactus');
});

Route::get('/template', function () {
    return view('welcome');
});

Route::get('/info/{id}/{username?}', function ($id, $username='Guest') {
   echo "ID: $id <br>"; 
   echo "Username: $username"; 
});


Route::get('/intro/{id}/{username?}/{role?}', function ($id, $username='Guest', $role = 'user') {
    $data = compact('id', 'username', 'role'); 
    return view('introduction')->with($data);
});